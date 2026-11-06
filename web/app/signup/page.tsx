import Link from "next/link";
import { signup } from "@/app/actions";

export const metadata = { title: "Register" };

const errors: Record<string, string> = {
  name: "Username must be 3 to 40 letters or numbers.",
  email: "Enter a valid email address.",
  password: "Use at least 12 characters, with a letter and a number. Both fields must match.",
  role: "Choose customer or trader.",
  address: "Enter an address.",
  taken: "That username or email is already registered.",
};

export default async function SignupPage({
  searchParams,
}: {
  searchParams: Promise<{ error?: string }>;
}) {
  const { error } = await searchParams;
  return (
    <section className="wrap section">
      <h1>Create an account</h1>
      {error && errors[error] ? <p className="error">{errors[error]}</p> : null}
      <form action={signup} className="stack panel">
        <label>Username <input name="username" autoComplete="username" required /></label>
        <label>Email <input name="email" type="email" autoComplete="email" required /></label>
        <label>Password <input name="password" type="password" autoComplete="new-password" minLength={12} required /></label>
        <label>Confirm password <input name="confirm" type="password" autoComplete="new-password" minLength={12} required /></label>
        <label>Address <input name="address" autoComplete="street-address" required /></label>
        <label>
          Account type
          <select name="role" required defaultValue="Customer">
            <option value="Customer">Customer</option>
            <option value="Trader">Trader</option>
          </select>
        </label>
        <button type="submit">Create account</button>
      </form>
      <p><Link href="/login">Already registered? Sign in</Link></p>
    </section>
  );
}
