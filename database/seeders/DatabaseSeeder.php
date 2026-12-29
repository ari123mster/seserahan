<?php

namespace Database\Seeders;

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

    /** Lists only. The sign-in account is created by `php artisan install`, never from a file. */
    public function run(): void
    {
        // Re-running the seeder must not duplicate a list the owner has already edited.
        if (Category::exists()) {
            return;
        }

        foreach (self::LISTS as $section => $categories) {
            foreach ($categories as $name => $items) {
                Category::create(['section' => $section, 'name' => $name])
                    ->items()
                    ->createMany(array_map(fn (string $item) => ['name' => $item], $items));
            }
        }
    }
}
