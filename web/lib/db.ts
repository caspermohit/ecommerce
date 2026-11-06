import { DatabaseSync } from "node:sqlite";
import path from "path";

const globalForDb = globalThis as unknown as { shopDb?: DatabaseSync };

function openDatabase(): DatabaseSync {
  const file = path.join(process.cwd(), "..", "data", "shop.sqlite");
  const database = new DatabaseSync(file);
  database.exec("PRAGMA foreign_keys = ON");
  const columns = database.prepare("PRAGMA table_info(ORDER1)").all() as { name: string }[];
  if (!columns.some((column) => column.name === "USER_ID")) {
    database.exec("ALTER TABLE ORDER1 ADD COLUMN USER_ID INTEGER");
  }
  database.exec(
    `CREATE TABLE IF NOT EXISTS MESSAGE (
      ID INTEGER PRIMARY KEY AUTOINCREMENT,
      NAME TEXT NOT NULL,
      EMAIL TEXT NOT NULL,
      BODY TEXT NOT NULL,
      CREATED_AT TEXT NOT NULL
    )`,
  );
  return database;
}

export function db(): DatabaseSync {
  if (!globalForDb.shopDb) {
    globalForDb.shopDb = openDatabase();
  }
  return globalForDb.shopDb;
}
