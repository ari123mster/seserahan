<?php

namespace App\Http\Requests;

use App\Enums\BuyTime;
use App\Support\Rupiah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'budget' => Rupiah::parse($this->input('budget')),
            'actual' => Rupiah::parse($this->input('actual')),
        ]);
    }

    public function rules(): array
    {
        $amount = ['nullable', 'integer', 'min:0', 'max:999999999999'];
        // http/https only: these values are rendered as href, so javascript: must never get in.
        $link = ['nullable', 'url:http,https', 'max:2048'];

        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'brand' => ['nullable', 'string', 'max:120'],
            'shopee_url' => $link,
            'tiktok_url' => $link,
            'budget' => $amount,
            'actual' => $amount,
            'buy_time' => ['nullable', Rule::enum(BuyTime::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
