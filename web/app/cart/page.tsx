import Image from "next/image";
import Link from "next/link";
import { removeFromCart, updateCart } from "@/app/actions";
import { getSession } from "@/lib/auth";
import { gbp, listCart } from "@/lib/catalog";

export const metadata = { title: "Cart" };

export default async function CartPage() {
  const session = await getSession();
  if (!session) {
    return (
      <section className="wrap section">
        <h1>Cart</h1>
        <p>Sign in to keep a cart.</p>
        <Link className="button" href="/login">Sign in</Link>
      </section>
    );
  }
  const lines = listCart(session.id);
  const total = lines.reduce((sum, line) => sum + Number(line.PRICE) * Number(line.QTY), 0);
  return (
    <section className="wrap section">
      <h1>Cart</h1>
      {lines.length === 0 ? <p>Your cart is empty.</p> : null}
      {lines.map((line) => (
        <div className="line" key={line.CART_ID}>
          <Image src={`/${line.IMAGE}`} alt="" width={84} height={84} />
          <div className="grow">
            <strong>{line.PRODUCT_NAME}</strong>
            <p className="meta">{line.SHOP_NAME} · {gbp(Number(line.PRICE))}</p>
          </div>
          <form action={updateCart} className="inline-form">
            <input type="hidden" name="cartId" value={line.CART_ID} />
            <label>
              Qty
              <input className="qty" name="qty" type="number" min={0} max={Math.min(99, Number(line.STOCK))} defaultValue={line.QTY} />
            </label>
            <button type="submit">Update</button>
          </form>
          <form action={removeFromCart}>
            <input type="hidden" name="cartId" value={line.CART_ID} />
            <button className="ghost" type="submit">Remove</button>
          </form>
        </div>
      ))}
      {lines.length > 0 ? (
        <>
          <p className="total">Total {gbp(total)}</p>
          <Link className="button" href="/checkout">Choose a collection time</Link>
        </>
      ) : (
        <Link href="/products">Back to the shop</Link>
      )}
    </section>
  );
}
