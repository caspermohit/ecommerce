import { redirect } from "next/navigation";
import { placeOrder } from "@/app/actions";
import { getSession } from "@/lib/auth";
import { collectionDays, gbp, listCart } from "@/lib/catalog";
import { SLOTS } from "@/lib/types";

export const metadata = { title: "Checkout" };

const slotLabel: Record<(typeof SLOTS)[number], string> = {
  "10-13": "10:00–13:00",
  "13-16": "13:00–16:00",
  "16-19": "16:00–19:00",
};

export default async function CheckoutPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const session = await getSession();
  if (!session) redirect("/login");
  const { error } = await searchParams;
  const lines = listCart(session.id);
  if (lines.length === 0) redirect("/cart");
  const days = collectionDays();
  const total = lines.reduce((sum, line) => sum + Number(line.PRICE) * Number(line.QTY), 0);
  return (
    <section className="wrap section">
      <h1>Collection</h1>
      <p>Pick a day in the next three, and one of the market slots. Total {gbp(total)}.</p>
      {error ? <p className="error">That slot is not available, or something in the cart is out of stock.</p> : null}
      <form action={placeOrder} className="form stack panel">
        <label>
          Day
          <select name="day" required defaultValue={days[0]?.value}>
            {days.map((day) => (
              <option key={day.value} value={day.value}>{day.label}</option>
            ))}
          </select>
        </label>
        <label>
          Time
          <select name="slot" required defaultValue={SLOTS[0]}>
            {SLOTS.map((slot) => (
              <option key={slot} value={slot}>{slotLabel[slot]}</option>
            ))}
          </select>
        </label>
        <button type="submit">Place order</button>
      </form>
    </section>
  );
}
