@php
    use App\Enums\BuyTime;
    use App\Enums\Section;
    use App\Support\Rupiah;

    $editing = $item->exists;
    $buyTime = old('buy_time', $item->buy_time?->value);
    $categoryId = (int) old('category_id', $item->category_id);
@endphp

<x-layouts.app :title="$editing ? 'Ubah '.$item->name : 'Tambah barang'" :section="$section" narrow>
    <header class="title-row">
        <div>
            <a class="action" href="{{ route('checklist', $section) }}">Kembali ke {{ $section->label() }}</a>
            <h1>{{ $editing ? 'Ubah barang' : 'Tambah barang' }}</h1>
        </div>
    </header>

    <form class="card form" method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('items.update', $item) : route('items.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-field name="name" label="Nama barang" :value="$item->name" maxlength="120" autocomplete="off" required />
        <x-field name="brand" label="Brand" :value="$item->brand" maxlength="120" autocomplete="off" />

        @if ($section === Section::Seserahan)
            <div class="field">
                <label for="category_id">Kategori</label>
                <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" aria-describedby="category_id-error" @enderror>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="error" id="category_id-error">{{ $message }}</p>
                @enderror
            </div>
        @else
            <input type="hidden" name="category_id" value="{{ $item->category_id }}">
        @endif

        <div class="field-pair">
            <x-field name="shopee_url" label="Link Shopee" type="url" inputmode="url" :value="$item->shopee_url"
                maxlength="2048" autocomplete="off" placeholder="https://shopee.co.id/..." />
            <x-field name="tiktok_url" label="Link TikTok" type="url" inputmode="url" :value="$item->tiktok_url"
                maxlength="2048" autocomplete="off" placeholder="https://www.tiktok.com/..." />
        </div>

        <fieldset class="field photo">
            <legend>Foto <span class="optional">opsional</span></legend>

            {{-- The script shows the chosen file here before anything is saved, and puts this picture back if the choice is cleared. --}}
            @if ($photo = $item->photoSrc())
                <img class="photo-now" src="{{ $photo }}" alt="Foto {{ $item->name }} saat ini" width="96" height="96" referrerpolicy="no-referrer" data-photo-preview>
            @endif

            <div class="field">
                <label for="photo">Unggah dari perangkat</label>
                {{-- With the script the browser's own English button gives way to "Pilih foto": the real input stays on top, transparent, so a tap, the keyboard and a dropped file all still reach it. --}}
                <div class="upload" data-upload>
                    <input type="file" id="photo" name="photo" accept="image/jpeg,image/png,image/webp" aria-describedby="photo-hint @error('photo') photo-error @enderror"
                        @error('photo') aria-invalid="true" @enderror>
                    <span class="btn upload-pick" aria-hidden="true" hidden>Pilih foto</span>
                    <span class="upload-name" aria-hidden="true" data-empty="Belum ada foto dipilih" hidden>Belum ada foto dipilih</span>
                </div>
                <p class="hint" id="photo-hint">JPG, PNG, atau WebP, paling besar 5 MB. Foto yang diunggah dipakai lebih dulu daripada link gambar.</p>
                @error('photo')
                    <p class="error" id="photo-error">{{ $message }}</p>
                @enderror
            </div>

            <x-field name="photo_url" label="Atau link gambar" type="url" inputmode="url" :value="$item->photo_url"
                maxlength="2048" autocomplete="off" placeholder="https://..." />

            @if ($item->photo_path)
                <label class="choice">
                    <input type="checkbox" name="remove_photo" value="1" @checked(old('remove_photo'))>
                    Hapus foto yang diunggah
                </label>
            @endif
        </fieldset>

        <div class="field-pair">
            <x-field name="budget" label="Budget" prefix="Rp" inputmode="numeric" autocomplete="off"
                :value="$item->budget === null ? null : Rupiah::format($item->budget)" />
            <x-field name="actual" label="Harga asli" prefix="Rp" inputmode="numeric" autocomplete="off"
                :value="$item->actual === null ? null : Rupiah::format($item->actual)" />
        </div>

        <fieldset class="field">
            <legend>Waktu beli</legend>
            <div class="choices">
                <label class="choice">
                    <input type="radio" name="buy_time" value="" @checked($buyTime === null)>
                    Belum ditentukan
                </label>
                @foreach (BuyTime::cases() as $case)
                    <label class="choice">
                        <input type="radio" name="buy_time" value="{{ $case->value }}" @checked($buyTime === $case->value)>
                        {{ $case->label() }}
                    </label>
                @endforeach
            </div>
            @error('buy_time')
                <p class="error">{{ $message }}</p>
            @enderror
        </fieldset>

        <x-field name="note" label="Keterangan" :value="$item->note" maxlength="255" autocomplete="off" />

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="{{ route('checklist', $section) }}">Batal</a>
        </div>
    </form>

    @if ($editing)
        <form class="card form" method="POST" action="{{ route('items.destroy', $item) }}"
            data-confirm="Hapus {{ $item->name }} dari daftar?">
            @csrf
            @method('DELETE')
            <h2>Hapus barang</h2>
            <p class="muted">{{ $item->name }} hilang dari daftar beserta link dan harganya, dan tidak bisa dikembalikan.</p>
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">Hapus {{ $item->name }}</button>
            </div>
        </form>
    @endif
</x-layouts.app>
