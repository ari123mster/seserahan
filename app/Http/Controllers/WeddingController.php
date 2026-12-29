<?php

namespace App\Http\Controllers;

use App\Enums\Section;
use App\Models\Wedding;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        ]));

        return redirect()->route('checklist', Section::Seserahan)->with('status', 'Nama pasangan disimpan.');
    }
}
