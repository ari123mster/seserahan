<?php

// Only the rules this app uses; any other rule falls back to the English file.
return [
    'boolean' => ':Attribute harus ya atau tidak.',
    'email' => ':Attribute harus berupa alamat email, misalnya nama@email.com.',
    'enum' => 'Pilihan :attribute tidak tersedia.',
    'exists' => ':Attribute yang dipilih sudah tidak ada.',
    'integer' => ':Attribute harus berupa angka rupiah tanpa huruf, misalnya 150000 atau 150.000.',
    'max' => [
        'numeric' => ':Attribute paling besar :max.',
        'string' => ':Attribute paling panjang :max karakter.',
    ],
    'min' => [
        'numeric' => ':Attribute paling kecil :min.',
        'string' => ':Attribute paling pendek :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'url' => ':Attribute harus berupa tautan lengkap yang diawali https://.',

    'attributes' => [
        'actual' => 'harga asli',
        'brand' => 'brand',
        'bride' => 'nama mempelai wanita',
        'budget' => 'budget',
        'buy_time' => 'waktu beli',
        'category_id' => 'kategori',
        'email' => 'email',
        'groom' => 'nama mempelai pria',
        'is_checked' => 'ceklis',
        'name' => 'nama',
        'note' => 'keterangan',
        'password' => 'kata sandi',
        'shopee_url' => 'link Shopee',
        'tiktok_url' => 'link TikTok',
    ],
];
