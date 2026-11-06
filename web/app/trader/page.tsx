import { redirect } from "next/navigation";
import { addProduct } from "@/app/actions";
import { getSession } from "@/lib/auth";
import { gbp } from "@/lib/catalog";
import { db } from "@/lib/db";
import { PRODUCT_IMAGES, SHOPS, type Product } from "@/lib/types";

export const metadata = { title: "Your stall" };

export default async function TraderPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const session = await getSession();
  if (!session || session.role !== "Trader") redirect("/login");
  const { error } = await searchParams;
  const products = db()
    .prepare("SELECT * FROM PRODUCT WHERE ENTERED_BY = ? ORDER BY PRODUCT_NAME")
    .all(session.name) as Product[];
  return (
    <section className="wrap section split">
      <div>
        <h1>Your stall</h1>
        {error ? <p className="error">Check the product fields and try again.</p> : null}
        <form action={addProduct} className="stack panel">
          <label>Name <input name="name" required /></label>
          <label>
            Shop
            <select name="shop" required defaultValue={SHOPS[0]}>
              {SHOPS.map((shop) => <option key={shop}>{shop}</option>)}
            </select>
          </label>
          <label>Price (£) <input name="price" type="number" min="0.01" step="0.01" required /></label>
          <label>Stock <input name="stock" type="number" min="0" step="1" required /></label>
          <label>Category <input name="category" required /></label>
          <label>Allergy <input name="allergy" required /></label>
          <label>Note <input name="info" required /></label>
          <label>
            Photo
            <select name="image" required defaultValue={PRODUCT_IMAGES[0]}>
              {PRODUCT_IMAGES.map((image) => <option key={image} value={image}>{image.replace("image/", "")}</option>)}
            </select>
          </label>
          <button type="submit">Add product</button>
        </form>
      </div>
      <div>
        <h2>Listed by you</h2>
        {products.length === 0 ? <p>Nothing listed under your username yet.</p> : null}
        <ul>
          {products.map((product) => (
            <li key={product.PRODUCT_ID}>
              {product.PRODUCT_NAME} · {product.SHOP_NAME} · {gbp(Number(product.PRICE))} · {product.STOCK} left
            </li>
          ))}
        </ul>
      </div>
    </section>
  );
}
