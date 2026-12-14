import { Routes } from '@angular/router';
import { ProductForm } from './pages/product-form/product-form';
import { ProductList } from './pages/product-list/product-list';

export const routes: Routes = [
  { path: '', pathMatch: 'full', redirectTo: 'products' },
  { path: 'products', component: ProductList, title: 'Productos | Ferretería' },
  { path: 'products/new', component: ProductForm, title: 'Nuevo producto | Ferretería' },
  { path: 'products/:id/edit', component: ProductForm, title: 'Editar producto | Ferretería' },
  { path: '**', redirectTo: 'products' },
];
