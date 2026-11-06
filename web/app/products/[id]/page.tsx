import Image from "next/image";
import Link from "next/link";
import { notFound } from "next/navigation";
import { addToCart } from "@/app/actions";
import { gbp, getProduct } from "@/lib/catalog";

export default async function ProductPage({
  params,
  searchParams,
}: {
  params: Promise<{ id: string }>;
  searchParams: Promise<{ error?: string }>;
}) {
  const { id } = await params;
  const { error } = await searchParams;
  const product = getProduct(Number(id));
  if (!product) notFound();
  const stock = Number(product.STOCK);
  return (
    <article className="product-layout">
      <Image
        className="product-photo"
        src={`/${product.IMAGE}`}
        alt={product.PRODUCT_NAME}
        width={900}
        height={900}
        priority
      />
      <div className="product-copy">
        <p className="kicker">{product.CATEGORY}</p>
        <h1>{product.PRODUCT_NAME}</h1>
        <p><Link href={`/products?shop=${encodeURIComponent(product.SHOP_NAME)}`}>{product.SHOP_NAME}</Link></p>
        <p className="price">{gbp(Number(product.PRICE))}</p>
        <p>{product.INFORMATION}</p>
        <p>Allergy: {product.ALLERGY_INFO}</p>
        <p>{stock > 0 ? `${stock} in stock` : "Out of stock"}</p>
        {error === "stock" ? <p className="error">That quantity is more than the stock left.</p> : null}
        {stock > 0 ? (
          <form action={addToCart} className="stack">
            <input type="hidden" name="id" value={product.PRODUCT_ID} />
            <label>
              Quantity
              <input className="qty" name="qty" type="number" min={1} max={Math.min(99, stock)} defaultValue={1} required />
            </label>
            <button type="submit">Add to cart</button>
          </form>
        ) : null}
      </div>
    </article>
  );
}
