<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:150'],
            'category' => ['nullable', 'integer', 'exists:categories,id'],
            'sort' => ['nullable', 'in:asc,desc'],
        ]);

        $restaurants = Restaurant::with('category')
            ->when($filters['search'] ?? null, fn ($query, $search) => $query->where('name', 'like', '%'.$search.'%'))
            ->when($filters['category'] ?? null, fn ($query, $category) => $query->where('category_id', $category))
            ->orderBy('name', $filters['sort'] ?? 'asc')
            ->orderBy('id')
            ->paginate(6)
            ->withQueryString();

        return view('restaurants.index', [
            'restaurants' => $restaurants,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Restaurant $restaurant): View
    {
        return view('restaurants.show', ['restaurant' => $restaurant->load('category')]);
    }
}
