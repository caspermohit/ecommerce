import Link from "next/link";
import { logout } from "@/app/actions";
import type { SessionUser } from "@/lib/types";

export function Header({ session, count }: { session: SessionUser | null; count: number }) {
  return (
    <header className="topbar">
      <a className="skip" href="#main">Skip to content</a>
      <Link className="mark" href="/">
        Cleck
        <small>E-market</small>
      </Link>
      <nav className="topnav" aria-label="Primary">
        <Link href="/products">Shop</Link>
        <Link href="/about">About</Link>
        <Link href="/contact">Contact</Link>
        {session?.role === "Trader" ? <Link href="/trader">Stall</Link> : null}
        {session?.role === "Admin" ? <Link href="/admin">Accounts</Link> : null}
        {session ? <Link href="/account">Account</Link> : <Link href="/signup">Register</Link>}
      </nav>
      <div className="top-actions">
        {session ? <span>{session.name}</span> : <Link href="/login">Sign in</Link>}
        {session ? (
          <form action={logout}>
            <button className="ghost" type="submit">Sign out</button>
          </form>
        ) : null}
        <Link className="bag" href="/cart">Bag {count}</Link>
      </div>
    </header>
  );
}
