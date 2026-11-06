import { db } from "@/lib/db";
import type { CartLine, OrderLine, Product, ShopCount } from "@/lib/types";

export function listShops(): ShopCount[] {
  return db()
    .prepare(
      "SELECT SHOP_NAME, COUNT(*) AS N FROM PRODUCT GROUP BY SHOP_NAME ORDER BY SHOP_NAME",
    )
    .all() as ShopCount[];
}

export function listProducts(shop?: string, query?: string): Product[] {
  const clauses: string[] = [];
  const params: Array<string> = [];
  if (shop) {
    clauses.push("SHOP_NAME = ?");
    params.push(shop);
  }
  if (query) {
    clauses.push("LOWER(PRODUCT_NAME) LIKE ?");
    params.push(`%${query.toLowerCase()}%`);
  }
  const where = clauses.length ? `WHERE ${clauses.join(" AND ")}` : "";
  return db()
    .prepare(`SELECT * FROM PRODUCT ${where} ORDER BY SHOP_NAME, PRODUCT_NAME`)
    .all(...params) as Product[];
}

export function getProduct(id: number): Product | undefined {
  return db().prepare("SELECT * FROM PRODUCT WHERE PRODUCT_ID = ?").get(id) as Product | undefined;
}

export function listCart(userId: number): CartLine[] {
  return db()
    .prepare(
      `SELECT c.CART_ID, c.QTY, p.PRODUCT_ID, p.PRODUCT_NAME, p.SHOP_NAME, p.PRICE, p.STOCK, p.IMAGE
       FROM CART c JOIN PRODUCT p ON p.PRODUCT_ID = c.PRODUCT_ID
       WHERE c.USER_ID = ?
       ORDER BY p.SHOP_NAME, p.PRODUCT_NAME`,
    )
    .all(userId) as CartLine[];
}

export function listOrders(userId: number): OrderLine[] {
  return db()
    .prepare(
      `SELECT o.ORDER_ID, o.TOTAL_ORDERS AS QTY, p.PRODUCT_NAME, p.PRICE,
              o.COLLECTION_DAY, o.COLLECTION_SLOT, o.ORDER_TIME
       FROM ORDER1 o JOIN PRODUCT p ON p.PRODUCT_ID = o.PRODUCT_ID
       WHERE o.USER_ID = ?
       ORDER BY o.ORDER_ID DESC`,
    )
    .all(userId) as OrderLine[];
}

export function gbp(value: number): string {
  return new Intl.NumberFormat("en-GB", { style: "currency", currency: "GBP" }).format(value);
}

export function collectionDays(): { value: string; label: string }[] {
  const days: { value: string; label: string }[] = [];
  const today = new Date();
  for (let offset = 0; offset < 3; offset += 1) {
    const date = new Date(today);
    date.setDate(today.getDate() + offset);
    const value = date.toISOString().slice(0, 10);
    const label = new Intl.DateTimeFormat("en-GB", {
      weekday: "long",
      day: "numeric",
      month: "short",
    }).format(date);
    days.push({ value, label });
  }
  return days;
}
