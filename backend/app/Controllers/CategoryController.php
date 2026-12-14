<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Category;

final class CategoryController extends Controller
{
    private Category $categories;

    public function __construct()
    {
        $this->categories = new Category(Database::connection());
    }

    // GET /api/categories
    public function index(): void
    {
        $this->json($this->categories->all());
    }
}
