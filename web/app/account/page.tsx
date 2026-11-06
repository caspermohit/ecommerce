import { redirect } from "next/navigation";
import { getSession } from "@/lib/auth";
import { gbp, listOrders } from "@/lib/catalog";
import { db } from "@/lib/db";

export const metadata = { title: "Account" };

export default async function AccountPage() {
  const session = await getSession();
  if (!session) redirect("/login");
  const profile = db()
    .prepare("SELECT EMAIL, ADDRESS, ROLE FROM User1 WHERE USER_ID = ?")
    .get(session.id) as { EMAIL: string; ADDRESS: string; ROLE: string };
  const orders = listOrders(session.id);
  return (
    <section className="wrap section">
      <h1>{session.name}</h1>
      <p>{profile.ROLE} · {profile.EMAIL || "No email saved"} · {profile.ADDRESS || "No address saved"}</p>
      <h2>Orders</h2>
      {orders.length === 0 ? <p>No orders yet.</p> : null}
      {orders.length > 0 ? (
        <table>
          <thead>
            <tr>
              <th>Item</th>
              <th>Qty</th>
              <th>Price</th>
              <th>Collection</th>
            </tr>
          </thead>
          <tbody>
            {orders.map((order) => (
              <tr key={order.ORDER_ID}>
                <td>{order.PRODUCT_NAME}</td>
                <td>{order.QTY}</td>
                <td>{gbp(Number(order.PRICE))}</td>
                <td>{order.COLLECTION_DAY} · {order.COLLECTION_SLOT}</td>
              </tr>
            ))}
          </tbody>
        </table>
      ) : null}
    </section>
  );
}
