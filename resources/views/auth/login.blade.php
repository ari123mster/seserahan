<x-layouts.base title="Masuk" class="guest">
    <div class="latar" aria-hidden="true">
        <x-ornamen jenis="ranting" class="latar-kanan" />
    </div>
    <header class="guest-brand">
        <p class="wordmark">{{ config('app.name') }}</p>
        <x-ornamen jenis="hantaran" class="guest-art" />
        <x-ornamen jenis="pemisah" class="guest-rule" />
        <p class="guest-say">Seserahan dan mahar: barang, link toko, budget, dan harga aslinya.</p>
    </header>

    <main class="login">
        <form class="card form" method="POST" action="{{ route('login') }}">
            @csrf
            <h1>Masuk</h1>

            <x-field name="email" label="Email" type="email" inputmode="email" autocomplete="username" required autofocus />
            <x-field name="password" label="Kata sandi" type="password" autocomplete="current-password" required />

            <label class="choice">
                <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                Ingat saya di perangkat ini
            </label>

            <button type="submit" class="btn btn-primary">Masuk</button>
        </form>
    </main>
</x-layouts.base>
