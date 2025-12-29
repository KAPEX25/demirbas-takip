<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\ItemAssignment;
use Illuminate\Http\Request;

class ItemAssignmentController extends Controller
{
    public function store(Request $request, Item $item)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
        ]);

        // Eğer zaten zimmetliyse ikinci kez zimmetleme
        if ($item->currentAssignment()->exists()) {
            return back()->withErrors(['user_id' => 'Bu eşya zaten birine zimmetli.']);
        }

        ItemAssignment::create([
            'item_id' => $item->id,
            'user_id' => $data['user_id'],
        ]);
        
        if ($item->status === 'broken') {
    return back()->withErrors(['user_id' => 'Arızalı eşya zimmetlenemez.']);
}


        // Durumu otomatik zimmetliye çek
        $item->update(['status' => 'assigned']);

        return back();
    }

    public function destroy(Item $item)
    {
        $assignment = $item->currentAssignment()->first();

        if (!$assignment) {
            return back();
        }

        $assignment->update(['returned_at' => now()]);

        // Durumu tekrar müsait yap
        $item->update(['status' => 'available']);

        return back();
    }
}
