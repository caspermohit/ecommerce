import type { Metadata } from "next";
import { Barlow, Barlow_Condensed } from "next/font/google";
import { cartCount, getSession } from "@/lib/auth";
import { Footer } from "@/components/footer";
import { Header } from "@/components/header";
import "./globals.css";

const display = Barlow_Condensed({ subsets: ["latin"], weight: ["600", "700"], variable: "--font-display" });
const body = Barlow({ subsets: ["latin"], weight: ["400", "600", "700"], variable: "--font-body" });

export const metadata: Metadata = {
  title: { default: "Cleck E-market", template: "%s · Cleck E-market" },
  description: "Food from five shops in Cleckhuddersfax, with one cart and one collection time.",
};

export default async function RootLayout({ children }: { children: React.ReactNode }) {
  const session = await getSession();
  const count = session ? cartCount(session.id) : 0;
  return (
    <html lang="en" className={`${display.variable} ${body.variable}`}>
      <body style={{ fontFamily: "var(--font-body)" }}>
        <Header session={session} count={count} />
        <main id="main">{children}</main>
        <Footer />
      </body>
    </html>
  );
}
