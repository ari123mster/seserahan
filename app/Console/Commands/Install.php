<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use function Laravel\Prompts\password;
use function Laravel\Prompts\text;

#[Signature('install
    {--email= : Email akun; kalau kosong ditanyakan}
    {--password= : Kata sandi; kalau kosong ditanyakan tanpa terlihat di layar}')]
#[Description('Siapkan tabel, isi daftar seserahan dari Excel, lalu buat atau perbarui akun untuk masuk')]
class Install extends Command
{
    public function handle(): int
    {
        $this->call('migrate', ['--force' => true]);
        $this->call('db:seed', ['--force' => true]);

        // Uploaded item photos live in storage/app/public and are served through this link.
        if (! file_exists(public_path('storage'))) {
            $this->call('storage:link');
        }

        $emailError = $this->check('email', 'required|email|max:255');
        $passwordError = $this->check('password', 'required|string|min:8');

        $email = $this->option('email') ?? text('Email akun', validate: $emailError);
        $password = $this->option('password') ?? password('Kata sandi (minimal 8 karakter)', validate: $passwordError);

        // Prompted values are already checked above; this catches bad --email / --password options.
        if ($error = $emailError($email) ?? $passwordError($password)) {
            $this->components->error($error);

            return self::FAILURE;
        }

        // The account is keyed by email, so running this again for the same email resets its password.
        $user = User::updateOrCreate(['email' => $email], ['name' => Str::before($email, '@'), 'password' => $password]);

        $this->components->info(($user->wasRecentlyCreated ? 'Akun dibuat: ' : 'Kata sandi diperbarui: ').$email);
        // Plain line: components->info() appends a full stop, which gets copied along with the URL.
        $this->line('  Masuk di '.route('login'));

        return self::SUCCESS;
    }

    /** @return \Closure(?string): ?string the first validation message for the value, or null when it is fine */
    private function check(string $field, string $rules): \Closure
    {
        return fn (?string $value) => Validator::make([$field => $value], [$field => $rules])->errors()->first($field) ?: null;
    }
}
