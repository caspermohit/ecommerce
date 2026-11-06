import Link from "next/link";

export const metadata = { title: "Order placed" };

export default function ThanksPage() {
  return (
    <section className="wrap section">
      <h1>Order placed</h1>
      <p>Your collection time is saved on your account.</p>
      <Link className="button" href="/account">View account</Link>
    </section>
  );
}
