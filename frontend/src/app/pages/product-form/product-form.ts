import { Component, OnInit, computed, inject, signal } from '@angular/core';
import { NonNullableFormBuilder, ReactiveFormsModule, Validators } from '@angular/forms';
import { ActivatedRoute, Router, RouterLink } from '@angular/router';
import { Category } from '../../models/category';
import {
  PRODUCT_UNITS,
  PRODUCT_UNIT_LABELS,
  ProductPayload,
  ProductUnit,
} from '../../models/product';
import { CategoryService } from '../../services/category.service';
import { ProductService } from '../../services/product.service';
import { describeHttpError } from '../../shared/http-error';

@Component({
  selector: 'app-product-form',
  imports: [ReactiveFormsModule, RouterLink],
  templateUrl: './product-form.html',
})
export class ProductForm implements OnInit {
  private readonly fb = inject(NonNullableFormBuilder);
  private readonly route = inject(ActivatedRoute);
  private readonly router = inject(Router);
  private readonly productService = inject(ProductService);
  private readonly categoryService = inject(CategoryService);

  protected readonly units = PRODUCT_UNITS;
  protected readonly unitLabels = PRODUCT_UNIT_LABELS;
  protected readonly categories = signal<Category[]>([]);
  protected readonly productId = signal<number | null>(null);
  protected readonly isEdit = computed(() => this.productId() !== null);
  protected readonly saving = signal(false);
  protected readonly error = signal<string | null>(null);

  protected readonly form = this.fb.group({
    code: ['', [Validators.required, Validators.maxLength(30)]],
    name: ['', [Validators.required, Validators.maxLength(120)]],
    category_id: [0, [Validators.required, Validators.min(1)]],
    unit: this.fb.control<ProductUnit>('unit', Validators.required),
    price: [0, [Validators.required, Validators.min(0)]],
    stock: [0, [Validators.required, Validators.min(0), Validators.pattern(/^\d+$/)]],
    description: [''],
  });

  ngOnInit(): void {
    this.categoryService.getAll().subscribe({
      next: (categories) => this.categories.set(categories),
      error: (err) => this.error.set(describeHttpError(err)),
    });

    const id = Number(this.route.snapshot.paramMap.get('id'));
    if (id) {
      this.productId.set(id);
      this.productService.getById(id).subscribe({
        next: ({ code, name, category_id, unit, price, stock, description }) =>
          this.form.setValue({
            code,
            name,
            category_id,
            unit,
            price,
            stock,
            description: description ?? '',
          }),
        error: (err) => this.error.set(describeHttpError(err)),
      });
    }
  }

  protected hasError(field: string): boolean {
    const control = this.form.get(field);
    return !!control && control.invalid && control.touched;
  }

  protected save(): void {
    if (this.form.invalid) {
      this.form.markAllAsTouched();
      return;
    }

    const value = this.form.getRawValue();
    const payload: ProductPayload = { ...value, description: value.description.trim() || null };
    const id = this.productId();
    const request$ = id
      ? this.productService.update(id, payload)
      : this.productService.create(payload);

    this.saving.set(true);
    this.error.set(null);
    request$.subscribe({
      next: () => this.router.navigate(['/products']),
      error: (err) => {
        this.error.set(describeHttpError(err));
        this.saving.set(false);
      },
    });
  }
}
