import Link from "next/link";
import { login } from "@/app/actions";

export const metadata = { title: "Sign in" };

export default async function LoginPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  return (
    <section className="wrap section">
      <h1>Sign in</h1>
      {error ? <p className="error">Those details do not match an account.</p> : null}
      <form action={login} className="stack panel">
        <label>Username <input name="username" autoComplete="username" required /></label>
        <label>Password <input name="password" type="password" autoComplete="current-password" required /></label>
        <button type="submit">Sign in</button>
      </form>
      <p><Link href="/signup">Create an account</Link></p>
    </section>
  );
}
