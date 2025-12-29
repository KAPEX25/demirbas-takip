<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CategoryController extends Controller
{
    public function index()
    {
        return Inertia::render('Categories/Index', [
            'categories' => Category::query()
                ->select('id', 'name', 'created_at')
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100', 'unique:categories,name'],
        ]);

        Category::create($validated);

        return back();
    }

    public function destroy(Category $category)
    {
        
         if ($category->items()->exists()) {
        return back()->withErrors([
            'category' => 'Bu kategoriye bağlı eşyalar var. Önce eşyaları başka kategoriye taşı ya da sil.',
        ]);
        }

        // 2) Yoksa güvenle sil
        $category->delete();

        return back();
    }
}
