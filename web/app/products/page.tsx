import Link from "next/link";
import { ProductCard } from "@/components/product-card";
import { listProducts, listShops } from "@/lib/catalog";

export const metadata = { title: "Shop" };

export default async function ProductsPage({
  searchParams,
}: {
  searchParams: Promise<{ shop?: string; q?: string }>;
}) {
  const params = await searchParams;
  const shop = params.shop?.trim() || "";
  const query = params.q?.trim() || "";
  const shops = listShops();
  const products = listProducts(shop || undefined, query || undefined);
  return (
    <section className="wrap section">
      <h1>Shop</h1>
      <form className="cluster" action="/products" method="get">
        <label>
          Search
          <input name="q" defaultValue={query} type="search" />
        </label>
        {shop ? <input type="hidden" name="shop" value={shop} /> : null}
        <button type="submit">Search</button>
      </form>
      <ul className="shop-row">
        <li><Link href="/products" aria-current={shop ? undefined : "page"}>All</Link></li>
        {shops.map((item) => (
          <li key={item.SHOP_NAME}>
            <Link
              href={`/products?shop=${encodeURIComponent(item.SHOP_NAME)}`}
              aria-current={shop === item.SHOP_NAME ? "page" : undefined}
            >
              {item.SHOP_NAME}
            </Link>
          </li>
        ))}
      </ul>
      {products.length === 0 ? <p>No products match that search.</p> : null}
      <div className="grid">
        {products.map((product) => (
          <ProductCard key={product.PRODUCT_ID} product={product} />
        ))}
      </div>
    </section>
  );
}
