@php
    use App\Enums\Section;
    use App\Enums\CategoryIcon;

    $editing = $category->exists;
    $currentIcon = old('icon', ($category->icon ?? CategoryIcon::Kotak)->value);
@endphp

<x-layouts.app :title="$editing ? 'Ubah kategori '.$category->name : 'Tambah kategori'" :section="Section::Seserahan" narrow>
    <header class="title-row">
        <div>
            <a class="action" href="{{ route('checklist', Section::Seserahan) }}">Kembali ke Seserahan</a>
            <h1>{{ $editing ? 'Ubah kategori' : 'Tambah kategori' }}</h1>
        </div>
    </header>

    <form class="card form" method="POST" action="{{ $editing ? route('categories.update', $category) : route('categories.store') }}">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <x-field name="name" label="Nama kategori" :value="$category->name" maxlength="80" autocomplete="off" required />

        <fieldset class="field icon-picker" @error('icon') aria-invalid="true" aria-describedby="icon-error" @enderror>
            <legend>Ikon</legend>
            <div class="icon-grid">
                @foreach (CategoryIcon::cases() as $icon)
                    <label>
                        <input class="sr" type="radio" name="icon" value="{{ $icon->value }}" @checked($currentIcon === $icon->value) required>
                        <span class="icon-tile">
                            <x-category-icon :icon="$icon" />
                            {{ $icon->label() }}
                            <span class="icon-mark"><x-check /></span>
                        </span>
                    </label>
                @endforeach
            </div>
            @error('icon')
                <p class="error" id="icon-error">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="{{ route('checklist', Section::Seserahan) }}">Batal</a>
        </div>
    </form>

    @if ($editing)
        <form class="card form" method="POST" action="{{ route('categories.destroy', $category) }}"
            data-confirm="Hapus kategori {{ $category->name }} beserta {{ $category->items_count }} barang di dalamnya?">
            @csrf
            @method('DELETE')
            <h2>Hapus kategori</h2>
            <p class="muted">
                @if ($category->items_count > 0)
                    Kategori {{ $category->name }} dan {{ $category->items_count }} barang di dalamnya ikut terhapus, dan tidak bisa dikembalikan.
                @else
                    Kategori {{ $category->name }} masih kosong. Menghapusnya tidak bisa dikembalikan.
                @endif
            </p>
            <div class="form-actions">
                <button type="submit" class="btn btn-danger">Hapus kategori {{ $category->name }}</button>
            </div>
        </form>
    @endif
</x-layouts.app>
