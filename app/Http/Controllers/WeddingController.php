<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Enums\Theme;
use App\Models\Wedding;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WeddingController extends Controller
{
    public function edit(): View
    {
        return view('wedding.form', ['wedding' => Wedding::sole()]);
    }

    public function update(Request $request): RedirectResponse
    {
        Wedding::sole()->update($request->validate([
            'groom' => ['required', 'string', 'max:60'],
            'bride' => ['required', 'string', 'max:60'],
            'theme' => ['required', Rule::enum(Theme::class)],
        ]));

        return redirect()->route('checklist', Section::Seserahan)->with('status', 'Pasangan dan tema disimpan.');
    }
}
