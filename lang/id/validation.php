<?php

// Only the rules this app uses; any other rule falls back to the English file.
return [
    'boolean' => ':Attribute harus ya atau tidak.',
    'dimensions' => ':Attribute terlalu besar. Pakai gambar yang sisi terpanjangnya paling banyak 8000 piksel.',
    'email' => ':Attribute harus berupa alamat email, misalnya nama@email.com.',
    'enum' => 'Pilihan :attribute tidak tersedia.',
    'exists' => ':Attribute yang dipilih sudah tidak ada.',
    'image' => ':Attribute harus berupa gambar.',
    'integer' => ':Attribute harus berupa angka rupiah tanpa huruf, misalnya 150000 atau 150.000.',
    'max' => [
        'file' => ':Attribute paling besar 5 MB.',
        'numeric' => ':Attribute paling besar :max.',
        'string' => ':Attribute paling panjang :max karakter.',
    ],
    'mimes' => ':Attribute harus berformat JPG, PNG, atau WebP.',
    'min' => [
        'numeric' => ':Attribute paling kecil :min.',
        'string' => ':Attribute paling pendek :min karakter.',
    ],
    'required' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'uploaded' => ':Attribute gagal diunggah. Coba lagi dengan file yang lebih kecil.',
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
        'icon' => 'ikon',
        'is_checked' => 'ceklis',
        'name' => 'nama',
        'note' => 'keterangan',
        'password' => 'kata sandi',
        'photo' => 'foto',
        'photo_url' => 'link gambar',
        'shopee_url' => 'link Shopee',
        'theme' => 'tema warna',
        'tiktok_url' => 'link TikTok',
    ],
];
