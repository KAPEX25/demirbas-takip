<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\User;
use Illuminate\Validation\Rule;

class ItemController extends Controller
{
    public function index()
    {
        return Inertia::render('Items/Index', [
            'items' => Item::with(['category', 'currentAssignment.user'])->latest()->get()->map(fn ($i) => [
                'id' => $i->id,
                'name' => $i->name,
                'status' => $i->status,
                'category' => [
                    'id' => $i->category->id,
                    'name' => $i->category->name,
                ],
                'assignee' => $i->currentAssignment?->user ? [
                    'id' => $i->currentAssignment->user->id,
                    'name' => $i->currentAssignment->user->name,
                ] : null,
            ]),
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        Item::create([
            'name' => $data['name'],
            'category_id' => $data['category_id'],
            'status' => 'available',
        ]);

        return back();
    }

    public function updateStatus(Request $request, Item $item)
{
    $data = $request->validate([
        'status' => ['required', Rule::in(['available', 'assigned', 'broken'])],
    ]);

    // Kural: assigned iken status'u dışarıdan değiştirmeyelim (zimmet sistemi kontrol etsin)
    if ($item->status === 'assigned' && $data['status'] !== 'assigned') {
        return back()->withErrors([
            'status' => 'Bu eşya zimmetliyken durumu değiştirilemez. Önce teslim al.',
        ]);
    }

    // Kural: broken iken assigned yapma (zimmetleme ile uğraşmayalım)
    if ($item->status === 'broken' && $data['status'] === 'assigned') {
        return back()->withErrors([
            'status' => 'Arızalı eşya zimmetlenemez.',
        ]);
    }

    $item->update(['status' => $data['status']]);

    return back();
}

    public function destroy(Item $item)
    {
        $item->delete();
        return back();
    }
}
