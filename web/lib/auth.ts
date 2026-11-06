import { createHmac, timingSafeEqual } from "crypto";
import { cookies } from "next/headers";
import { cache } from "react";
import { db } from "@/lib/db";
import type { Role, SessionUser } from "@/lib/types";

const COOKIE = "cleck_session";

function secret(): string {
  return process.env.AUTH_SECRET || "cleck-dev-secret-change-in-env";
}

function sign(body: string): string {
  return createHmac("sha256", secret()).update(body).digest("base64url");
}

export function encodeSession(user: SessionUser): string {
  const body = Buffer.from(JSON.stringify(user)).toString("base64url");
  return `${body}.${sign(body)}`;
}

function decodeSession(token: string | undefined): SessionUser | null {
  if (!token) return null;
  const [body, mac] = token.split(".");
  if (!body || !mac) return null;
  const expected = sign(body);
  const left = Buffer.from(mac);
  const right = Buffer.from(expected);
  if (left.length !== right.length || !timingSafeEqual(left, right)) return null;
  try {
    const parsed = JSON.parse(Buffer.from(body, "base64url").toString()) as SessionUser;
    if (!parsed.id || !parsed.name || !parsed.role) return null;
    return parsed;
  } catch {
    return null;
  }
}

export const getSession = cache(async (): Promise<SessionUser | null> => {
  const jar = await cookies();
  const session = decodeSession(jar.get(COOKIE)?.value);
  if (!session) return null;
  const row = db()
    .prepare("SELECT USER_ID, NAME, ROLE FROM User1 WHERE USER_ID = ?")
    .get(session.id) as { USER_ID: number; NAME: string; ROLE: Role } | undefined;
  if (!row) return null;
  return { id: row.USER_ID, name: row.NAME, role: row.ROLE };
});

export async function setSessionCookie(user: SessionUser): Promise<void> {
  const jar = await cookies();
  jar.set(COOKIE, encodeSession(user), {
    httpOnly: true,
    sameSite: "lax",
    secure: process.env.NODE_ENV === "production",
    path: "/",
    maxAge: 60 * 60 * 24 * 14,
  });
}

export async function clearSessionCookie(): Promise<void> {
  const jar = await cookies();
  jar.delete(COOKIE);
}

export function cartCount(userId: number): number {
  const row = db()
    .prepare("SELECT COALESCE(SUM(QTY), 0) AS N FROM CART WHERE USER_ID = ?")
    .get(userId) as { N: number };
  return Number(row.N);
}
