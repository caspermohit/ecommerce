export type Role = "Customer" | "Trader" | "Admin";

export type SessionUser = {
  id: number;
  name: string;
  role: Role;
};

export type Product = {
  PRODUCT_ID: number;
  PRODUCT_NAME: string;
  SHOP_NAME: string;
  PRICE: number;
  STOCK: number;
  INFORMATION: string;
  CATEGORY: string;
  ALLERGY_INFO: string;
  IMAGE: string;
  ENTERED_BY: string;
};

export type ShopCount = {
  SHOP_NAME: string;
  N: number;
};

export type CartLine = {
  CART_ID: number;
  QTY: number;
  PRODUCT_ID: number;
  PRODUCT_NAME: string;
  SHOP_NAME: string;
  PRICE: number;
  STOCK: number;
  IMAGE: string;
};

export type OrderLine = {
  ORDER_ID: number;
  QTY: number;
  PRODUCT_NAME: string;
  PRICE: number;
  COLLECTION_DAY: string;
  COLLECTION_SLOT: string;
  ORDER_TIME: string;
};

export const SHOPS = [
  "Fresh Mart",
  "Fresh Meat",
  "Fresh Bakery",
  "Fish Shop",
  "Fresh Deli",
] as const;

export const SLOTS = ["10-13", "13-16", "16-19"] as const;

export const PRODUCT_IMAGES = [
  "image/fruit1.jpg",
  "image/fruit2.jpg",
  "image/veg1.jpg",
  "image/veg2.jpg",
  "image/beef.jpg",
  "image/chickenbreast.jpg",
  "image/wholechicken.jpg",
  "image/wings.jpg",
  "image/porkbelly.jpg",
  "image/porkrib.jpg",
  "image/bread.jpg",
  "image/pastry.jpg",
  "image/cake1.jpg",
  "image/rohu.jpg",
  "image/tuna.jpg",
  "image/coffee.jpg",
] as const;
