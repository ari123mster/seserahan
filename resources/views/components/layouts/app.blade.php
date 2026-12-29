@props(['title', 'section', 'narrow' => false])

<x-layouts.base :title="$title" class="shell">
    <a class="skip" href="#konten">Langsung ke isi</a>

    <header class="side">
        <p class="wordmark">{{ config('app.name') }}</p>

        <p class="couple">
            <span class="couple-word">Pernikahan</span>
            <span class="couple-name">{{ config('seserahan.couple.groom') }}</span>
            <span class="couple-heart">
                <svg viewBox="0 0 16 16" width="14" height="14" aria-hidden="true" focusable="false">
                    <path d="M8 14s-5.5-3.6-5.5-7.5A3 3 0 0 1 8 4.9a3 3 0 0 1 5.5 1.6C13.5 10.4 8 14 8 14z" fill="currentColor"/>
                </svg>
                <span class="sr">dengan</span>
            </span>
            <span class="couple-name">{{ config('seserahan.couple.bride') }}</span>
        </p>

        <nav aria-label="Daftar">
            @foreach (\App\Enums\Section::cases() as $case)
                <a href="{{ route('checklist', $case) }}"
                    @if ($case === $section) aria-current="{{ request()->routeIs('checklist') ? 'page' : 'true' }}" @endif>{{ $case->label() }}</a>
            @endforeach
        </nav>

        <div class="account">
            <p class="account-email">{{ auth()->user()->email }}</p>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn">Keluar</button>
            </form>
        </div>
    </header>

    <main id="konten" @class(['narrow' => $narrow])>
        @if (session('status'))
            <p class="stamp" role="status">{{ session('status') }}</p>
        @endif

        {{ $slot }}
    </main>
</x-layouts.base>
