import Link from "next/link";
import { ProductCard } from "@/components/product-card";
import { listProducts, listShops } from "@/lib/catalog";

export default function HomePage() {
  const shops = listShops();
  const products = listProducts();
  return (
    <>
      <section className="billboard">
        <div className="billboard-copy">
          <p className="kicker">Cleckhuddersfax</p>
          <h1>Cleck<br />E-market</h1>
          <p className="lede">
            Food from Fresh Mart, Fresh Meat, Fresh Bakery, Fish Shop, and Fresh Deli.
            One cart. Collection from 10:00 to 19:00.
          </p>
        </div>
        <ol className="stall-index">
          {shops.map((shop, index) => (
            <li key={shop.SHOP_NAME}>
              <Link href={`/products?shop=${encodeURIComponent(shop.SHOP_NAME)}`}>
                {String(index + 1).padStart(2, "0")} {shop.SHOP_NAME}
                <span>{shop.N}</span>
              </Link>
            </li>
          ))}
        </ol>
      </section>
      <section className="wrap section">
        <div className="section-head">
          <h2>On the board</h2>
          <Link href="/products">All products</Link>
        </div>
        <div className="board">
          {products.map((product) => (
            <ProductCard key={product.PRODUCT_ID} product={product} />
          ))}
        </div>
      </section>
    </>
  );
}
