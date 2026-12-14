<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Core\Response;
use App\Models\Category;
use App\Models\Product;

final class ProductController extends Controller
{
    private Product $products;
    private Category $categories;

    public function __construct()
    {
        $db = Database::connection();
        $this->products = new Product($db);
        $this->categories = new Category($db);
    }

    // GET /api/products?search=&category_id=
    public function index(): void
    {
        $search = trim((string) ($_GET['search'] ?? ''));
        $categoryId = ($_GET['category_id'] ?? '') !== '' ? (int) $_GET['category_id'] : null;

        $this->json($this->products->all($search, $categoryId));
    }

    // GET /api/products/{id}
    public function show(int $id): void
    {
        $product = $this->products->find($id);

        $product === null
            ? $this->json(['message' => 'Producto no encontrado.'], 404)
            : $this->json($product);
    }

    // POST /api/products
    public function store(): void
    {
        $data = $this->sanitize($this->input());
        $errors = $this->validate($data);

        if ($errors !== []) {
            $this->json(['message' => 'Los datos enviados no son válidos.', 'errors' => $errors], 422);
            return;
        }

        $id = $this->products->create($data);
        $this->json($this->products->find($id), 201);
    }

    // PUT /api/products/{id}
    public function update(int $id): void
    {
        if ($this->products->find($id) === null) {
            $this->json(['message' => 'Producto no encontrado.'], 404);
            return;
        }

        $data = $this->sanitize($this->input());
        $errors = $this->validate($data, $id);

        if ($errors !== []) {
            $this->json(['message' => 'Los datos enviados no son válidos.', 'errors' => $errors], 422);
            return;
        }

        $this->products->update($id, $data);
        $this->json($this->products->find($id));
    }

    // DELETE /api/products/{id}
    public function destroy(int $id): void
    {
        if ($this->products->find($id) === null) {
            $this->json(['message' => 'Producto no encontrado.'], 404);
            return;
        }

        $this->products->delete($id);
        Response::noContent();
    }

    private function sanitize(array $input): array
    {
        $description = trim((string) ($input['description'] ?? ''));

        return [
            'code' => strtoupper(trim((string) ($input['code'] ?? ''))),
            'name' => trim((string) ($input['name'] ?? '')),
            'description' => $description === '' ? null : $description,
            'category_id' => (int) ($input['category_id'] ?? 0),
            'unit' => (string) ($input['unit'] ?? ''),
            'price' => is_numeric($input['price'] ?? null) ? (float) $input['price'] : -1,
            'stock' => is_numeric($input['stock'] ?? null) ? (int) $input['stock'] : -1,
        ];
    }

    /** @return array<string, string> field => message */
    private function validate(array $data, ?int $ignoreId = null): array
    {
        $errors = [];

        if ($data['code'] === '' || mb_strlen($data['code']) > 30) {
            $errors['code'] = 'El código es obligatorio (máx. 30 caracteres).';
        } elseif ($this->products->codeExists($data['code'], $ignoreId)) {
            $errors['code'] = 'Ya existe un producto con este código.';
        }

        if ($data['name'] === '' || mb_strlen($data['name']) > 120) {
            $errors['name'] = 'El nombre es obligatorio (máx. 120 caracteres).';
        }

        if (!$this->categories->exists($data['category_id'])) {
            $errors['category_id'] = 'Selecciona una categoría válida.';
        }

        if (!in_array($data['unit'], Product::UNITS, true)) {
            $errors['unit'] = 'Selecciona una unidad válida.';
        }

        if ($data['price'] < 0) {
            $errors['price'] = 'El precio debe ser un número mayor o igual a 0.';
        }

        if ($data['stock'] < 0) {
            $errors['stock'] = 'El stock debe ser un número entero mayor o igual a 0.';
        }

        return $errors;
    }
}
