import Image from "next/image";
import Link from "next/link";
import { addToCart } from "@/app/actions";
import { gbp } from "@/lib/catalog";
import type { Product } from "@/lib/types";

export function ProductCard({ product }: { product: Product }) {
  const stock = Number(product.STOCK);
  return (
    <article className="tile">
      <Link className="tile-photo" href={`/products/${product.PRODUCT_ID}`}>
        <Image
          src={`/${product.IMAGE}`}
          alt={product.PRODUCT_NAME}
          width={800}
          height={800}
          sizes="(max-width: 860px) 100vw, 33vw"
        />
        <span className="sticker">{gbp(Number(product.PRICE))}</span>
      </Link>
      <div className="tile-meta">
        <p className="meta">{product.SHOP_NAME}</p>
        <h2><Link href={`/products/${product.PRODUCT_ID}`}>{product.PRODUCT_NAME}</Link></h2>
        <p className="meta">{stock > 0 ? `${stock} left` : "Sold out"} · {product.ALLERGY_INFO}</p>
        {stock > 0 ? (
          <form action={addToCart}>
            <input type="hidden" name="id" value={product.PRODUCT_ID} />
            <label>
              Qty
              <input className="qty" name="qty" type="number" min={1} max={Math.min(99, stock)} defaultValue={1} required />
            </label>
            <button type="submit">Add</button>
          </form>
        ) : (
          <button type="button" disabled>Sold out</button>
        )}
      </div>
    </article>
  );
}
