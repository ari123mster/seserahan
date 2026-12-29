<?php

namespace App\Http\Controllers;

use App\Enums\BuyTime;
use App\Enums\Section;
use App\Models\Category;
use Illuminate\View\View;

class ChecklistController extends Controller
{
    public function show(Section $section): View
    {
        $categories = Category::where('section', $section)->with('items')->orderBy('id')->get();
        $items = $categories->flatMap->items;

        return view('checklist', [
            'section' => $section,
            'categories' => $categories,
            'summary' => [
                'total' => $items->count(),
                'checked' => $items->where('is_checked', true)->count(),
                'soon' => $items->where('is_checked', false)->where('buy_time', BuyTime::Soon)->count(),
                'budget' => (int) $items->sum('budget'),
                'actual' => (int) $items->sum('actual'),
            ],
        ]);
    }
}
