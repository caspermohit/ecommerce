import Link from "next/link";
import { SHOPS } from "@/lib/types";

export const metadata = { title: "About" };

export default function AboutPage() {
  return (
    <section className="wrap section split">
      <div>
        <p className="kicker">About</p>
        <h1>Cleck E-market</h1>
        <p>
          The market lists food from five traders in Cleckhuddersfax. You collect from a slot
          between 10:00 and 19:00.
        </p>
        <ul>
          {SHOPS.map((shop) => (
            <li key={shop}>
              <Link href={`/products?shop=${encodeURIComponent(shop)}`}>{shop}</Link>
            </li>
          ))}
        </ul>
      </div>
      <aside className="panel">
        <h2>Where to reach the shop</h2>
        <p>Kathmandu, Nepal</p>
        <p>01677767</p>
        <p><a href="mailto:clecks.emarket@gmail.com">clecks.emarket@gmail.com</a></p>
        <h2>Sponsors</h2>
        <p>Leeds Beckett University. The British College.</p>
        <p>Project manager: Rohit Raj Pandey.</p>
      </aside>
    </section>
  );
}
