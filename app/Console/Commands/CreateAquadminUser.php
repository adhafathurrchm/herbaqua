<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class CreateAquadminUser extends Command
{
    protected $signature = 'aquadmin:create-user {username} {password}';

    protected $description = 'Buat atau perbarui password akun admin Aquadmin dengan hash bcrypt';

    public function handle(): int
    {
        if (!Schema::hasTable('login')) {
            $this->error('Tabel login belum ada. Jalankan php artisan migrate terlebih dahulu.');
            return self::FAILURE;
        }

        $username = trim((string) $this->argument('username'));
        $password = (string) $this->argument('password');

        if ($username === '' || strlen($password) < 8) {
            $this->error('Username tidak boleh kosong dan password minimal 8 karakter.');
            return self::FAILURE;
        }

        $exists = DB::table('login')->where('user', $username)->exists();
        $hashed = Hash::make($password);

        if ($exists) {
            DB::table('login')->where('user', $username)->update(['password' => $hashed]);
            $this->info("Password untuk akun '{$username}' berhasil diperbarui (bcrypt).");
        } else {
            DB::table('login')->insert([
                'user' => $username,
                'password' => $hashed,
            ]);
            $this->info("Akun admin '{$username}' berhasil dibuat (bcrypt).");
        }

        return self::SUCCESS;
    }
}
