<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('categories.index', [
            'categories' => Category::withCount('restaurants')->orderBy('name')->paginate(6),
        ]);
    }

    public function show(Category $category): View
    {
        return view('categories.show', [
            'category' => $category,
            'restaurants' => $category->restaurants()->with('category')->orderBy('name')->orderBy('id')->paginate(6),
        ]);
    }
}
