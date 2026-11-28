<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CategoryRequest;
use App\Models\Category;
use App\Services\CatalogueService;
use Illuminate\Database\QueryException;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', ['categories' => Category::withCount('restaurants')->orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('admin.categories.form', ['category' => new Category]);
    }

    public function store(CategoryRequest $request, CatalogueService $catalogue): RedirectResponse
    {
        $catalogue->save(new Category, $request->validated(), $request->file('image'));

        return to_route('admin.categories.index')->with('status', 'Categoria criada com sucesso.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(CategoryRequest $request, Category $category, CatalogueService $catalogue): RedirectResponse
    {
        $cleaned = $catalogue->save($category, $request->validated(), $request->file('image'));

        return to_route('admin.categories.index')->with('status', 'Categoria atualizada com sucesso.')
            ->with('warning', $cleaned ? null : 'Os dados foram guardados, mas a imagem antiga não pôde ser removida do serviço de imagens.');
    }

    public function confirmDelete(Category $category): View
    {
        return view('admin.confirm-delete', [
            'record' => $category, 'type' => 'categoria', 'resource' => 'categories',
            'blocked' => $category->restaurants()->exists(),
        ]);
    }

    public function destroy(Category $category, CatalogueService $catalogue): RedirectResponse
    {
        if ($category->restaurants()->exists()) {
            return back()->withErrors(['category' => 'Esta categoria tem restaurantes associados. Mova ou apague esses restaurantes antes de apagar a categoria.']);
        }

        try {
            $cleaned = $catalogue->delete($category);
        } catch (QueryException $exception) {
            if (in_array($exception->errorInfo[1] ?? null, [1451, 19], true)) {
                return back()->withErrors(['category' => 'Não é possível apagar uma categoria com restaurantes associados.']);
            }
            throw $exception;
        }

        return to_route('admin.categories.index')->with('status', 'Categoria apagada com sucesso.')
            ->with('warning', $cleaned ? null : 'O registo foi apagado, mas a imagem não pôde ser removida do serviço de imagens.');
    }
}
