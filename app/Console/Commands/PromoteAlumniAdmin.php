<?php

namespace App\Console\Commands;

use App\Models\AlumniAccount;
use Illuminate\Console\Command;

class PromoteAlumniAdmin extends Command
{
    protected $signature = 'alumni:make-admin {email : Email akun alumni}';

    protected $description = 'Tetapkan akun alumni sebagai admin portal alumni';

    public function handle(): int
    {
        $account = AlumniAccount::query()->where('email', $this->argument('email'))->first();

        if (! $account) {
            $this->error('Akun alumni tidak ditemukan. Minta pengguna mendaftar terlebih dahulu.');

            return self::FAILURE;
        }

        $account->forceFill(['role' => 'admin'])->save();
        $this->info('Akun alumni berhasil ditetapkan sebagai admin portal alumni.');

        return self::SUCCESS;
    }
}
