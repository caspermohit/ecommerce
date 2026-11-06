import { redirect } from "next/navigation";
import { getSession } from "@/lib/auth";
import { db } from "@/lib/db";

export const metadata = { title: "Accounts" };

type Account = {
  USER_ID: number;
  NAME: string;
  EMAIL: string;
  ROLE: string;
  ADDRESS: string;
};

export default async function AdminPage() {
  const session = await getSession();
  if (!session || session.role !== "Admin") redirect("/login");
  const users = db()
    .prepare("SELECT USER_ID, NAME, EMAIL, ROLE, ADDRESS FROM User1 ORDER BY ROLE, NAME")
    .all() as Account[];
  return (
    <section className="wrap section">
      <h1>Accounts</h1>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Address</th>
          </tr>
        </thead>
        <tbody>
          {users.map((user) => (
            <tr key={user.USER_ID}>
              <td>{user.NAME}</td>
              <td>{user.EMAIL}</td>
              <td>{user.ROLE}</td>
              <td>{user.ADDRESS}</td>
            </tr>
          ))}
        </tbody>
      </table>
    </section>
  );
}
