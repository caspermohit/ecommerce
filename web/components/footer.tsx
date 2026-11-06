import Link from "next/link";

export function Footer() {
  return (
    <footer className="site-footer">
      <div className="wrap footer-grid">
        <div>
          <strong>Cleck E-market</strong>
          <p>Kathmandu · 01677767</p>
        </div>
        <div>
          <strong>Stalls</strong>
          <ul>
            <li><Link href="/products?shop=Fresh%20Mart">Fresh Mart</Link></li>
            <li><Link href="/products?shop=Fresh%20Meat">Fresh Meat</Link></li>
            <li><Link href="/products?shop=Fresh%20Bakery">Fresh Bakery</Link></li>
            <li><Link href="/products?shop=Fish%20Shop">Fish Shop</Link></li>
            <li><Link href="/products?shop=Fresh%20Deli">Fresh Deli</Link></li>
          </ul>
        </div>
        <div>
          <strong>Desk</strong>
          <ul>
            <li><Link href="/about">About</Link></li>
            <li><Link href="/contact">Contact</Link></li>
            <li><a href="mailto:clecks.emarket@gmail.com">clecks.emarket@gmail.com</a></li>
          </ul>
        </div>
      </div>
    </footer>
  );
}
