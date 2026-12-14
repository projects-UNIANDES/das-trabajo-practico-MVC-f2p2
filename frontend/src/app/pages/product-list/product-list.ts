import { CurrencyPipe } from '@angular/common';
import { Component, OnInit, inject, signal } from '@angular/core';
import { takeUntilDestroyed } from '@angular/core/rxjs-interop';
import { NonNullableFormBuilder, ReactiveFormsModule } from '@angular/forms';
import { RouterLink } from '@angular/router';
import { Category } from '../../models/category';
import { PRODUCT_UNIT_LABELS, Product } from '../../models/product';
import { CategoryService } from '../../services/category.service';
import { ProductService } from '../../services/product.service';
import { describeHttpError } from '../../shared/http-error';

@Component({
  selector: 'app-product-list',
  imports: [CurrencyPipe, ReactiveFormsModule, RouterLink],
  templateUrl: './product-list.html',
})
export class ProductList implements OnInit {
  private readonly productService = inject(ProductService);
  private readonly categoryService = inject(CategoryService);
  private readonly fb = inject(NonNullableFormBuilder);

  protected readonly lowStockLimit = 10;
  protected readonly unitLabels = PRODUCT_UNIT_LABELS;
  protected readonly products = signal<Product[]>([]);
  protected readonly categories = signal<Category[]>([]);
  protected readonly loading = signal(false);
  protected readonly error = signal<string | null>(null);

  protected readonly filters = this.fb.group({
    search: [''],
    categoryId: [0],
  });

  constructor() {
    this.filters.controls.categoryId.valueChanges
      .pipe(takeUntilDestroyed())
      .subscribe(() => this.load());
  }

  ngOnInit(): void {
    this.categoryService.getAll().subscribe({
      next: (categories) => this.categories.set(categories),
      error: (err) => this.error.set(describeHttpError(err)),
    });
    this.load();
  }

  protected load(): void {
    const { search, categoryId } = this.filters.getRawValue();
    this.loading.set(true);
    this.error.set(null);

    this.productService.getAll({ search: search.trim(), categoryId }).subscribe({
      next: (products) => {
        this.products.set(products);
        this.loading.set(false);
      },
      error: (err) => {
        this.error.set(describeHttpError(err));
        this.loading.set(false);
      },
    });
  }

  protected clearFilters(): void {
    this.filters.reset(undefined, { emitEvent: false });
    this.load();
  }

  protected remove(product: Product): void {
    if (!confirm(`¿Eliminar "${product.name}"?`)) {
      return;
    }

    this.productService.delete(product.id).subscribe({
      next: () => this.products.update((list) => list.filter((p) => p.id !== product.id)),
      error: (err) => this.error.set(describeHttpError(err)),
    });
  }
}
