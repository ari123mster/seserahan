<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ItemController extends Controller
{
    public function create(Request $request): View
    {
        $category = Category::findOrFail($request->integer('kategori'));

        return $this->form(new Item(['category_id' => $category->id]), $category->section);
    }

    public function store(ItemRequest $request): RedirectResponse
    {
        return $this->backToItem(Item::create($request->validated()), 'ditambahkan');
    }

    public function edit(Item $item): View
    {
        return $this->form($item, $item->category->section);
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        $item->update($request->validated());

        return $this->backToItem($item, 'disimpan');
    }

    public function toggle(Request $request, Item $item): RedirectResponse
    {
        // The form sends the wanted state instead of "flip it", so a double submit cannot undo itself.
        $item->update($request->validate(['is_checked' => ['required', 'boolean']]));

        return redirect()->route('checklist', $item->category->section)->withFragment('barang-'.$item->id);
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('checklist', $item->category->section)
            ->withFragment('kategori-'.$item->category_id)
            ->with('status', "{$item->name} dihapus.");
    }

    private function form(Item $item, Section $section): View
    {
        return view('items.form', [
            'item' => $item,
            'section' => $section,
            'categories' => Category::where('section', $section)->orderBy('id')->get(),
        ]);
    }

    private function backToItem(Item $item, string $verb): RedirectResponse
    {
        return redirect()->route('checklist', $item->category->section)
            ->withFragment('barang-'.$item->id)
            ->with('status', "{$item->name} {$verb}.");
    }
}
