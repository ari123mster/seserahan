<?php

namespace App\Http\Controllers;

use App\Enums\CategoryIcon;
use App\Enums\Section;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Categories exist on the Seserahan sheet only; Mahar keeps its single built-in list. */
class CategoryController extends Controller
{
    public function create(): View
    {
        return view('categories.form', ['category' => new Category]);
    }

    public function store(Request $request): RedirectResponse
    {
        $category = Category::create($this->validated($request) + ['section' => Section::Seserahan]);

        return $this->backToCategory($category, 'ditambahkan');
    }

    public function edit(Category $category): View
    {
        $this->ensureEditable($category);

        return view('categories.form', ['category' => $category->loadCount('items')]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->ensureEditable($category);
        $category->update($this->validated($request));

        return $this->backToCategory($category, 'disimpan');
    }

    public function destroy(Category $category): RedirectResponse
    {
        $this->ensureEditable($category);
        // One by one instead of the database cascade, so each item's uploaded photo is removed from disk too.
        $category->items->each->delete();
        $category->delete();

        return redirect()->route('checklist', Section::Seserahan)->with('status', "Kategori {$category->name} dihapus.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'icon' => ['required', Rule::enum(CategoryIcon::class)],
        ]);
    }

    private function ensureEditable(Category $category): void
    {
        abort_unless($category->section === Section::Seserahan, 404);
    }

    private function backToCategory(Category $category, string $verb): RedirectResponse
    {
        return redirect()->route('checklist', Section::Seserahan)
            ->withFragment('kategori-'.$category->id)
            ->with('status', "Kategori {$category->name} {$verb}.");
    }
}
