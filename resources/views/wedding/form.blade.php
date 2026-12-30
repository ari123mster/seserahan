@php
    use App\Enums\Section;
    use App\Enums\Theme;

    $chosen = old('theme', $wedding->theme->value);
@endphp

<x-layouts.app title="Pasangan dan tema" narrow>
    <header class="title-row">
        <div>
            <a class="action" href="{{ route('checklist', Section::Seserahan) }}">Kembali ke Seserahan</a>
            <h1>Pasangan dan tema</h1>
        </div>
    </header>

    <form class="card form" method="POST" action="{{ route('wedding.update') }}">
        @csrf
        @method('PUT')

        <x-field name="groom" label="Nama mempelai pria" :value="$wedding->groom" maxlength="60" autocomplete="off" required />
        <x-field name="bride" label="Nama mempelai wanita" :value="$wedding->bride" maxlength="60" autocomplete="off" required />

        <fieldset class="field" @error('theme') aria-describedby="theme-error" @enderror>
            <legend>Tema warna</legend>
            <div class="themes">
                @foreach (Theme::cases() as $theme)
                    <label class="theme-option">
                        <input type="radio" name="theme" value="{{ $theme->value }}" @checked($chosen === $theme->value)>
                        <span class="theme-swatch" aria-hidden="true">
                            @foreach ($theme->swatch() as $colour)
                                <span style="background: {{ $colour }}"></span>
                            @endforeach
                        </span>
                        <span class="theme-name">{{ $theme->label() }}</span>
                        <span class="theme-tick" aria-hidden="true"><x-check /></span>
                    </label>
                @endforeach
            </div>
            @error('theme')
                <p class="error" id="theme-error">{{ $message }}</p>
            @enderror
        </fieldset>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a class="btn" href="{{ route('checklist', Section::Seserahan) }}">Batal</a>
        </div>
    </form>
</x-layouts.app>
