<?php

namespace App\Http\Requests;

use App\Enums\BuyTime;
use App\Support\Rupiah;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ItemRequest extends FormRequest
{
    /** Whole rupiah, after Rupiah::parse() has stripped "Rp" and the thousands dots. */
    public const AMOUNT = ['nullable', 'integer', 'min:0', 'max:999999999999'];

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
        // http/https only: these values are rendered as href or src, so javascript: must never get in.
        $link = ['nullable', 'url:http,https', 'max:2048'];

        return [
            'category_id' => ['required', 'integer', Rule::exists('categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'brand' => ['nullable', 'string', 'max:120'],
            'shopee_url' => $link,
            'tiktok_url' => $link,
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_url' => $link,
            'remove_photo' => ['boolean'],
            'budget' => self::AMOUNT,
            'actual' => self::AMOUNT,
            'buy_time' => ['nullable', Rule::enum(BuyTime::class)],
            'note' => ['nullable', 'string', 'max:255'],
        ];
    }
}
