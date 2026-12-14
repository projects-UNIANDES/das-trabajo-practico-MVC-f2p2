export const PRODUCT_UNITS = ['unit', 'box', 'bag', 'meter', 'kg', 'gallon', 'roll'] as const;

export type ProductUnit = (typeof PRODUCT_UNITS)[number];

export const PRODUCT_UNIT_LABELS: Record<ProductUnit, string> = {
  unit: 'Unidad',
  box: 'Caja',
  bag: 'Saco',
  meter: 'Metro',
  kg: 'Kilogramo',
  gallon: 'Galón',
  roll: 'Rollo',
};

export interface Product {
  id: number;
  code: string;
  name: string;
  description: string | null;
  category_id: number;
  category_name: string;
  unit: ProductUnit;
  price: number;
  stock: number;
}

export type ProductPayload = Omit<Product, 'id' | 'category_name'>;

export interface ProductFilters {
  search?: string;
  categoryId?: number | null;
}
