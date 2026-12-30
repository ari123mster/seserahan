<?php

namespace Database\Seeders;

use App\Enums\CategoryIcon;
use App\Enums\Section;
use App\Models\Category;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /** Rows of the "List Seserahan" spreadsheet, in sheet order. */
    private const LISTS = [
        Section::Seserahan->value => [
            'Prayer Set' => ['Mukena', 'Sajadah', 'Al-Quran'],
            'Toiletries' => ['Handuk', 'Sabun', 'Shampo', 'Conditioner', 'Tooth set'],
            'Body Care' => ['Body Lotion', 'Body Serum', 'Deodorant', 'Parfum'],
            'Skincare' => ['Facial Wash', 'Cleansing', 'Moisturizer', 'Sunscreen'],
            'Make Up' => ['Bedak', 'Skin tint', 'Lipstik', 'Lip tint', 'Maskara', 'Blush On', 'Brush Make Up', 'Eye Shadow', 'Tempat Brush'],
            'Clothes' => ['Sarimbit Set', 'Dress', 'Hijab'],
            'Underwear' => ['Piyama', 'Celana Dalam', 'Bra'],
            'Accessories' => ['Flatshoes', 'Sandal', 'Tas'],
        ],
        Section::Mahar->value => [
            'Mahar' => ['Emas Batangan', 'Uang Tunai', 'Box Mahar'],
        ],
    ];

    /** The icon each starting list wears. A list the owner adds later picks its own in the form. */
    private const ICONS = [
        'Prayer Set' => CategoryIcon::Sajadah,
        'Toiletries' => CategoryIcon::Botol,
        'Body Care' => CategoryIcon::Losion,
        'Skincare' => CategoryIcon::Serum,
        'Make Up' => CategoryIcon::Lipstik,
        'Clothes' => CategoryIcon::Baju,
        'Underwear' => CategoryIcon::Gantungan,
        'Accessories' => CategoryIcon::Perhiasan,
        'Mahar' => CategoryIcon::Cincin,
    ];

    /** Lists only. The sign-in account is created by `php artisan install`, never from a file. */
    public function run(): void
    {
        // Re-running the seeder must not duplicate a list the owner has already edited.
        if (Category::exists()) {
            return;
        }

        foreach (self::LISTS as $section => $categories) {
            foreach ($categories as $name => $items) {
                Category::create(['section' => $section, 'name' => $name, 'icon' => self::ICONS[$name]])
                    ->items()
                    ->createMany(array_map(fn (string $item) => ['name' => $item], $items));
            }
        }
    }
}
