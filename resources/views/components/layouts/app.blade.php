@props(['title', 'section' => null, 'narrow' => false])

@php
    use App\Enums\Section;
    use App\Models\Category;
    use App\Models\Wedding;

    $wedding = Wedding::sole();
    // The phone's "Tambah" button adds to the list being looked at; from a form page that is the Seserahan list.
    $addTo = Category::where('section', $section ?? Section::Seserahan)->orderBy('id')->value('id');
    // A phone shows the couple as one short line of first names.
    $firstName = fn (string $name) => strtok(trim($name), ' ');
@endphp

<x-layouts.base :title="$title" class="shell">
    <a class="skip" href="#konten">Langsung ke isi</a>

    <div class="latar" aria-hidden="true">
        <x-ornamen jenis="ranting" class="latar-kiri" />
        <x-ornamen jenis="ranting" class="latar-kanan" />
    </div>

    <header class="side">
        <p class="wordmark">{{ config('app.name') }}</p>

        <div class="couple">
            <span class="couple-word">Pernikahan</span>
            <p class="couple-names">
                <span class="couple-name">{{ $wedding->groom }}<a class="pencil-link couple-edit" href="{{ route('wedding.edit') }}#groom" aria-label="Ubah nama mempelai pria"><x-pencil /></a></span>
                <span class="couple-heart">
                    <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false">
                        <path d="M8 14s-5.5-3.6-5.5-7.5A3 3 0 0 1 8 4.9a3 3 0 0 1 5.5 1.6C13.5 10.4 8 14 8 14z" fill="currentColor"/>
                    </svg>
                    <span class="sr">dengan</span>
                </span>
                <span class="couple-name">{{ $wedding->bride }}<a class="pencil-link couple-edit" href="{{ route('wedding.edit') }}#bride" aria-label="Ubah nama mempelai wanita"><x-pencil /></a></span>
            </p>
            <p class="couple-short">
                <span>{{ $firstName($wedding->groom) }} &amp; {{ $firstName($wedding->bride) }}</span>
                <svg class="couple-short-heart" viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false">
                    <path d="M8 14s-5.5-3.6-5.5-7.5A3 3 0 0 1 8 4.9a3 3 0 0 1 5.5 1.6C13.5 10.4 8 14 8 14z" fill="currentColor"/>
                </svg>
                <a class="pencil-link" href="{{ route('wedding.edit') }}" aria-label="Ubah nama pasangan"><x-pencil /></a>
            </p>
            <x-ornamen jenis="pemisah" class="couple-rule" />
        </div>

        <nav aria-label="Daftar">
            @foreach (Section::cases() as $case)
                <a href="{{ route('checklist', $case) }}"
                    @if ($case === $section) aria-current="{{ request()->routeIs('checklist') ? 'page' : 'true' }}" @endif>{{ $case->label() }}</a>
            @endforeach
        </nav>

        <div class="account">
            <p class="account-email">{{ auth()->user()->email }}</p>
            <div class="account-actions">
                {{-- Light or dark is kept on this device by the script, so the button only appears once the script runs. --}}
                <button type="button" class="btn btn-icon" data-mode-toggle aria-pressed="false" hidden>
                    <svg class="icon-moon" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <path d="M20 14.5A8 8 0 0 1 9.5 4a8 8 0 1 0 10.5 10.5z" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    <svg class="icon-sun" viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false">
                        <g fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="12" cy="12" r="4"/>
                            <path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4"/>
                        </g>
                    </svg>
                    <span class="sr">Mode gelap</span>
                </button>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main id="konten" @class(['narrow' => $narrow])>
        @if (session('status'))
            <p class="stamp" role="status">{{ session('status') }}</p>
        @endif

        {{ $slot }}
    </main>

    {{-- On a phone the two lists and "add" move to the bottom edge, where a thumb reaches them; the styles show only one of the two navigations at a time. --}}
    <nav class="tabbar" aria-label="Daftar">
        <a href="{{ route('checklist', Section::Seserahan) }}" @if ($section === Section::Seserahan) aria-current="{{ request()->routeIs('checklist') ? 'page' : 'true' }}" @endif>
            <span class="tab-icon"><x-category-icon :icon="\App\Enums\CategoryIcon::Kotak" /></span>
            {{ Section::Seserahan->label() }}
        </a>
        <a class="tab-add" href="{{ $addTo ? route('items.create', ['kategori' => $addTo]) : route('categories.create') }}">
            <svg viewBox="0 0 24 24" width="24" height="24" aria-hidden="true" focusable="false">
                <path d="M12 5v14M5 12h14" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round"/>
            </svg>
            <span class="sr">{{ $addTo ? 'Tambah barang' : 'Tambah kategori' }}</span>
        </a>
        <a href="{{ route('checklist', Section::Mahar) }}" @if ($section === Section::Mahar) aria-current="{{ request()->routeIs('checklist') ? 'page' : 'true' }}" @endif>
            <span class="tab-icon"><x-category-icon :icon="\App\Enums\CategoryIcon::Cincin" /></span>
            {{ Section::Mahar->label() }}
        </a>
    </nav>

    {{-- Outside #konten on purpose: the list is swapped in place after every save, and the message must outlive the swap. --}}
    <p class="toast" role="status" hidden></p>
</x-layouts.base>
