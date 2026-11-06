import { sendMessage } from "@/app/actions";

export const metadata = { title: "Contact" };

export default async function ContactPage({
  searchParams,
}: {
  searchParams: Promise<{ sent?: string; error?: string }>;
}) {
  const { sent, error } = await searchParams;
  return (
    <section className="wrap section split">
      <div>
        <h1>Contact</h1>
        <p>Email <a href="mailto:clecks.emarket@gmail.com">clecks.emarket@gmail.com</a> or call 01677767.</p>
        {sent ? <p className="notice">Message saved. The shop can read it from the database.</p> : null}
        {error ? <p className="error">Enter your name, a real email, and a short message.</p> : null}
        <form action={sendMessage} className="stack">
          <label>Name <input name="name" autoComplete="name" required /></label>
          <label>Email <input name="email" type="email" autoComplete="email" required /></label>
          <label>Message <textarea name="message" required /></label>
          <button type="submit">Send</button>
        </form>
      </div>
    </section>
  );
}
