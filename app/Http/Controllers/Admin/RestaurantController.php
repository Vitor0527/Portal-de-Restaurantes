<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\RestaurantRequest;
use App\Models\Category;
use App\Models\Restaurant;
use App\Services\CatalogueService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RestaurantController extends Controller
{
    public function index(): View
    {
        return view('admin.restaurants.index', ['restaurants' => Restaurant::with('category')->orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.restaurants.form', ['restaurant' => new Restaurant, 'categories' => Category::orderBy('name')->get()]);
    }

    public function store(RestaurantRequest $request, CatalogueService $catalogue): RedirectResponse
    {
        $catalogue->save(new Restaurant, $request->validated(), $request->file('image'));

        return to_route('admin.restaurants.index')->with('status', 'Restaurante criado com sucesso.');
    }

    public function edit(Restaurant $restaurant): View
    {
        return view('admin.restaurants.form', ['restaurant' => $restaurant, 'categories' => Category::orderBy('name')->get()]);
    }

    public function update(RestaurantRequest $request, Restaurant $restaurant, CatalogueService $catalogue): RedirectResponse
    {
        $cleaned = $catalogue->save($restaurant, $request->validated(), $request->file('image'));

        return to_route('admin.restaurants.index')->with('status', 'Restaurante atualizado com sucesso.')
            ->with('warning', $cleaned ? null : 'Os dados foram guardados, mas a imagem antiga não pôde ser removida do serviço de imagens.');
    }

    public function confirmDelete(Restaurant $restaurant): View
    {
        return view('admin.confirm-delete', ['record' => $restaurant, 'type' => 'restaurante', 'resource' => 'restaurants', 'blocked' => false]);
    }

    public function destroy(Restaurant $restaurant, CatalogueService $catalogue): RedirectResponse
    {
        $cleaned = $catalogue->delete($restaurant);

        return to_route('admin.restaurants.index')->with('status', 'Restaurante apagado com sucesso.')
            ->with('warning', $cleaned ? null : 'O registo foi apagado, mas a imagem não pôde ser removida do serviço de imagens.');
    }
}
