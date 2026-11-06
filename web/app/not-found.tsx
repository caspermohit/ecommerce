import Link from "next/link";

export default function NotFound() {
  return (
    <section className="wrap section">
      <h1>That page is not in the market.</h1>
      <Link href="/products">Back to the shop</Link>
    </section>
  );
}
