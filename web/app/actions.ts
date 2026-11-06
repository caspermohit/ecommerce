"use server";

import bcrypt from "bcryptjs";
import { redirect } from "next/navigation";
import { revalidatePath } from "next/cache";
import { clearSessionCookie, getSession, setSessionCookie } from "@/lib/auth";
import { collectionDays, getProduct, listCart } from "@/lib/catalog";
import { db } from "@/lib/db";
import { PRODUCT_IMAGES, SHOPS, SLOTS, type Role } from "@/lib/types";

function clean(value: FormDataEntryValue | null): string {
  return typeof value === "string" ? value.trim() : "";
}

function passwordOk(password: string): boolean {
  return password.length >= 12 && /[A-Za-z]/.test(password) && /\d/.test(password);
}

export async function login(formData: FormData) {
  const name = clean(formData.get("username"));
  const password = clean(formData.get("password"));
  const row = db()
    .prepare("SELECT USER_ID, NAME, ROLE, PASSWORD FROM User1 WHERE NAME = ?")
    .get(name) as { USER_ID: number; NAME: string; ROLE: Role; PASSWORD: string } | undefined;
  const hash = row?.PASSWORD.replace(/^\$2y\$/, "$2a$") ?? "";
  if (!row || !bcrypt.compareSync(password, hash)) {
    redirect("/login?error=1");
  }
  await setSessionCookie({ id: row.USER_ID, name: row.NAME, role: row.ROLE });
  if (row.ROLE === "Admin") redirect("/admin");
  if (row.ROLE === "Trader") redirect("/trader");
  redirect("/account");
}

export async function logout() {
  await clearSessionCookie();
  redirect("/");
}

export async function signup(formData: FormData) {
  const name = clean(formData.get("username"));
  const email = clean(formData.get("email"));
  const password = clean(formData.get("password"));
  const confirm = clean(formData.get("confirm"));
  const role = clean(formData.get("role"));
  const address = clean(formData.get("address"));
  if (!/^[A-Za-z0-9]{3,40}$/.test(name)) redirect("/signup?error=name");
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) redirect("/signup?error=email");
  if (password !== confirm || !passwordOk(password)) redirect("/signup?error=password");
  if (role !== "Customer" && role !== "Trader") redirect("/signup?error=role");
  if (address.length < 3 || address.length > 200) redirect("/signup?error=address");
  const existing = db()
    .prepare("SELECT USER_ID FROM User1 WHERE NAME = ? OR EMAIL = ?")
    .get(name, email);
  if (existing) redirect("/signup?error=taken");
  const hash = bcrypt.hashSync(password, 12);
  const result = db()
    .prepare(
      `INSERT INTO User1 (NAME, EMAIL, CONTACT_NO, ADDRESS, GENDER, ROLE, PASSWORD, VKEY)
       VALUES (?, ?, ?, ?, ?, ?, ?, ?)`,
    )
    .run(name, email, "", address, "", role, hash, "");
  await setSessionCookie({ id: Number(result.lastInsertRowid), name, role });
  redirect(role === "Trader" ? "/trader" : "/account");
}

export async function addToCart(formData: FormData) {
  const session = await getSession();
  if (!session) redirect("/login");
  const id = Number(clean(formData.get("id")));
  const qty = Number(clean(formData.get("qty")));
  const product = getProduct(id);
  if (!product || !Number.isInteger(qty) || qty < 1 || qty > 99) redirect("/products");
  const existing = db()
    .prepare("SELECT CART_ID, QTY FROM CART WHERE USER_ID = ? AND PRODUCT_ID = ?")
    .get(session.id, id) as { CART_ID: number; QTY: number } | undefined;
  const nextQty = (existing?.QTY ?? 0) + qty;
  if (nextQty > product.STOCK) redirect(`/products/${id}?error=stock`);
  if (existing) {
    db().prepare("UPDATE CART SET QTY = ? WHERE CART_ID = ?").run(nextQty, existing.CART_ID);
  } else {
    db().prepare("INSERT INTO CART (USER_ID, PRODUCT_ID, QTY) VALUES (?, ?, ?)").run(session.id, id, qty);
  }
  revalidatePath("/cart");
  redirect("/cart");
}

export async function updateCart(formData: FormData) {
  const session = await getSession();
  if (!session) redirect("/login");
  const cartId = Number(clean(formData.get("cartId")));
  const qty = Number(clean(formData.get("qty")));
  const line = db()
    .prepare(
      `SELECT c.CART_ID, p.STOCK FROM CART c JOIN PRODUCT p ON p.PRODUCT_ID = c.PRODUCT_ID
       WHERE c.CART_ID = ? AND c.USER_ID = ?`,
    )
    .get(cartId, session.id) as { CART_ID: number; STOCK: number } | undefined;
  if (!line) redirect("/cart");
  if (qty === 0) {
    db().prepare("DELETE FROM CART WHERE CART_ID = ? AND USER_ID = ?").run(cartId, session.id);
  } else if (Number.isInteger(qty) && qty > 0 && qty <= line.STOCK && qty <= 99) {
    db().prepare("UPDATE CART SET QTY = ? WHERE CART_ID = ?").run(qty, cartId);
  }
  revalidatePath("/cart");
}

export async function removeFromCart(formData: FormData) {
  const session = await getSession();
  if (!session) redirect("/login");
  const cartId = Number(clean(formData.get("cartId")));
  db().prepare("DELETE FROM CART WHERE CART_ID = ? AND USER_ID = ?").run(cartId, session.id);
  revalidatePath("/cart");
}

export async function placeOrder(formData: FormData) {
  const session = await getSession();
  if (!session) redirect("/login");
  const day = clean(formData.get("day"));
  const slot = clean(formData.get("slot"));
  const allowedDays = new Set(collectionDays().map((item) => item.value));
  if (!allowedDays.has(day) || !SLOTS.includes(slot as (typeof SLOTS)[number])) {
    redirect("/checkout?error=slot");
  }
  const lines = listCart(session.id);
  if (lines.length === 0) redirect("/cart");
  const database = db();
  database.exec("BEGIN");
  try {
    for (const line of lines) {
      const fresh = getProduct(line.PRODUCT_ID);
      if (!fresh || fresh.STOCK < line.QTY) {
        throw new Error("stock");
      }
      database.prepare("UPDATE PRODUCT SET STOCK = STOCK - ? WHERE PRODUCT_ID = ?").run(line.QTY, line.PRODUCT_ID);
      database
        .prepare(
          `INSERT INTO ORDER1 (TOTAL_ORDERS, PRODUCT_ID, PAYMENT_STATUS, ORDER_TIME, COLLECTION_SLOT, COLLECTION_DAY, DELIVER_STATUS, USER_ID)
           VALUES (?, ?, 'Y', datetime('now'), ?, ?, 'N', ?)`,
        )
        .run(line.QTY, line.PRODUCT_ID, slot, day, session.id);
    }
    database.prepare("DELETE FROM CART WHERE USER_ID = ?").run(session.id);
    database.exec("COMMIT");
  } catch {
    database.exec("ROLLBACK");
    redirect("/checkout?error=stock");
  }
  revalidatePath("/");
  redirect("/checkout/thanks");
}

export async function sendMessage(formData: FormData) {
  const name = clean(formData.get("name"));
  const email = clean(formData.get("email"));
  const body = clean(formData.get("message"));
  if (name.length < 2 || name.length > 80) redirect("/contact?error=1");
  if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) redirect("/contact?error=1");
  if (body.length < 5 || body.length > 2000) redirect("/contact?error=1");
  db()
    .prepare("INSERT INTO MESSAGE (NAME, EMAIL, BODY, CREATED_AT) VALUES (?, ?, ?, datetime('now'))")
    .run(name, email, body);
  redirect("/contact?sent=1");
}

export async function addProduct(formData: FormData) {
  const session = await getSession();
  if (!session || session.role !== "Trader") redirect("/login");
  const name = clean(formData.get("name"));
  const shop = clean(formData.get("shop"));
  const price = Number(clean(formData.get("price")));
  const stock = Number(clean(formData.get("stock")));
  const category = clean(formData.get("category"));
  const allergy = clean(formData.get("allergy"));
  const info = clean(formData.get("info"));
  const image = clean(formData.get("image"));
  if (name.length < 2 || name.length > 80) redirect("/trader?error=1");
  if (!SHOPS.includes(shop as (typeof SHOPS)[number])) redirect("/trader?error=1");
  if (!Number.isFinite(price) || price <= 0 || price > 500) redirect("/trader?error=1");
  if (!Number.isInteger(stock) || stock < 0 || stock > 999) redirect("/trader?error=1");
  if (!PRODUCT_IMAGES.includes(image as (typeof PRODUCT_IMAGES)[number])) redirect("/trader?error=1");
  if (category.length < 2 || allergy.length < 2 || info.length < 2) redirect("/trader?error=1");
  db()
    .prepare(
      `INSERT INTO PRODUCT (PRODUCT_NAME, SHOP_NAME, PRICE, DISCOUNT_ID, STOCK, INFORMATION, REVIEW, CATEGORY, ALLERGY_INFO, IMAGE, ENTERED_BY)
       VALUES (?, ?, ?, '0', ?, ?, '', ?, ?, ?, ?)`,
    )
    .run(name, shop, price, stock, info.slice(0, 240), category.slice(0, 40), allergy.slice(0, 120), image, session.name);
  revalidatePath("/");
  revalidatePath("/products");
  redirect("/trader");
}
