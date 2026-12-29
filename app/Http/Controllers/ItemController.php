<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Http\Requests\ItemRequest;
use App\Models\Category;
use App\Models\Item;
use App\Support\Photo;
use App\Support\Rupiah;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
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
        return $this->backToItem($this->save($request, new Item), 'ditambahkan');
    }

    public function edit(Item $item): View
    {
        return $this->form($item, $item->category->section);
    }

    public function update(ItemRequest $request, Item $item): RedirectResponse
    {
        return $this->backToItem($this->save($request, $item), 'disimpan');
    }

    public function toggle(Request $request, Item $item): RedirectResponse
    {
        // The form sends the wanted state instead of "flip it", so a double submit cannot undo itself.
        $item->update($request->validate(['is_checked' => ['required', 'boolean']]));

        return $this->backToRow($item);
    }

    /** Budget or harga asli typed straight into the list; each cell posts only its own field. */
    public function amounts(Request $request, Item $item): RedirectResponse
    {
        $typed = array_map(Rupiah::parse(...), $request->only('budget', 'actual'));

        $item->update(Validator::make($typed, ['budget' => ItemRequest::AMOUNT, 'actual' => ItemRequest::AMOUNT])->validate());

        return $this->backToRow($item);
    }

    public function destroy(Item $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('checklist', $item->category->section)
            ->withFragment('kategori-'.$item->category_id)
            ->with('status', "{$item->name} dihapus.");
    }

    private function save(ItemRequest $request, Item $item): Item
    {
        $data = $request->safe()->except(['photo', 'remove_photo']);

        if ($request->hasFile('photo')) {
            $data['photo_path'] = Photo::store($request->file('photo'));
            Photo::delete($item->photo_path);
        } elseif ($request->boolean('remove_photo')) {
            $data['photo_path'] = null;
            Photo::delete($item->photo_path);
        }

        $item->fill($data)->save();

        return $item;
    }

    private function form(Item $item, Section $section): View
    {
        return view('items.form', [
            'item' => $item,
            'section' => $section,
            'categories' => Category::where('section', $section)->orderBy('id')->get(),
        ]);
    }

    private function backToRow(Item $item): RedirectResponse
    {
        return redirect()->route('checklist', $item->category->section)->withFragment('barang-'.$item->id);
    }

    private function backToItem(Item $item, string $verb): RedirectResponse
    {
        return $this->backToRow($item)->with('status', "{$item->name} {$verb}.");
    }
}
