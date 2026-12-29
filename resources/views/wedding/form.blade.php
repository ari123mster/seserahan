@php
    use App\Enums\Section;
@endphp

<x-layouts.app title="Ubah nama pasangan" narrow>
    <header class="title-row">
        <div>
            <a class="action" href="{{ route('checklist', Section::Seserahan) }}">Kembali ke Seserahan</a>
            <h1>Ubah nama pasangan</h1>
        </div>
    </header>

    <form class="card form" method="POST" action="{{ route('wedding.update') }}">
        @csrf
        @method('PUT')

        <x-field name="groom" label="Nama mempelai pria" :value="$wedding->groom" maxlength="60" autocomplete="off" required />
        <x-field name="bride" label="Nama mempelai wanita" :value="$wedding->bride" maxlength="60" autocomplete="off" required />

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="{{ route('checklist', Section::Seserahan) }}">Batal</a>
        </div>
    </form>
</x-layouts.app>
