<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Models\User;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('admin:create', function () {
    $name = $this->ask('Nama admin');
    $email = $this->ask('Email admin');
    $password = $this->secret('Kata sandi (minimal 8 karakter)');
    $confirmation = $this->secret('Ulangi kata sandi');

    $validator = Validator::make(
        ['name' => $name, 'email' => $email, 'password' => $password],
        [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
        ],
    );

    if ($validator->fails()) {
        $this->error($validator->errors()->first());

        return 1;
    }

    if ($password !== $confirmation) {
        $this->error('Konfirmasi kata sandi tidak cocok.');

        return 1;
    }

    User::query()->create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
    ]);

    $this->info('Akun admin berhasil dibuat.');

    return 0;
})->purpose('Buat akun untuk masuk ke dashboard admin');

Artisan::command('db:create', function () {
    $driver = config('database.default');

    if (! in_array($driver, ['mysql', 'mariadb'], true)) {
        $this->error('Perintah ini hanya mendukung koneksi MySQL atau MariaDB.');

        return 1;
    }

    $connection = config("database.connections.{$driver}");
    $database = $connection['database'] ?? '';
    $charset = $connection['charset'] ?? 'utf8mb4';
    $collation = $connection['collation'] ?? 'utf8mb4_unicode_ci';

    if (! is_string($database) || strlen($database) > 64 || ! preg_match('/\A[A-Za-z0-9_$-]+\z/', $database)) {
        $this->error('Nama database di DB_DATABASE tidak valid. Gunakan maksimal 64 karakter: huruf, angka, _, $, atau -.');

        return 1;
    }

    if (! preg_match('/\A[A-Za-z0-9_]+\z/', $charset) || ! preg_match('/\A[A-Za-z0-9_]+\z/', $collation)) {
        $this->error('Konfigurasi charset atau collation database tidak valid.');

        return 1;
    }

    try {
        $dsn = ! empty($connection['unix_socket'])
            ? "mysql:unix_socket={$connection['unix_socket']};charset={$charset}"
            : "mysql:host={$connection['host']};port={$connection['port']};charset={$charset}";
        $options = $connection['options'] ?? [];
        $options[\PDO::ATTR_ERRMODE] = \PDO::ERRMODE_EXCEPTION;
        $pdo = new \PDO($dsn, $connection['username'], $connection['password'], $options);
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET {$charset} COLLATE {$collation}");
    } catch (\PDOException $exception) {
        $this->error('Gagal membuat database: '.$exception->getMessage());

        return 1;
    }

    $this->info("Database `{$database}` berhasil dibuat atau sudah tersedia.");

    return 0;
})->purpose('Buat database MySQL/MariaDB sesuai konfigurasi .env');

Artisan::command('db:update {name}', function (string $name) {
    $driver = config('database.default');

    if (! in_array($driver, ['mysql', 'mariadb'], true)) {
        $this->error('Perintah ini hanya mendukung koneksi MySQL atau MariaDB.');

        return 1;
    }

    if (strlen($name) > 64 || ! preg_match('/\A[A-Za-z0-9_-]+\z/', $name)) {
        $this->error('Nama database tidak valid. Gunakan maksimal 64 karakter: huruf, angka, _ atau -.');

        return 1;
    }

    $envPath = base_path('.env');

    if (! File::exists($envPath) || ! is_writable($envPath)) {
        $this->error('File .env tidak ditemukan atau tidak dapat ditulis.');

        return 1;
    }

    $databaseConfigKey = "database.connections.{$driver}.database";
    $engineConfigKey = "database.connections.{$driver}.engine";
    $originalDatabase = config($databaseConfigKey);
    $originalEngine = config($engineConfigKey);
    config([
        $databaseConfigKey => $name,
        $engineConfigKey => 'InnoDB',
    ]);
    DB::purge($driver);

    if ($this->call('db:create') !== 0) {
        config([
            $databaseConfigKey => $originalDatabase,
            $engineConfigKey => $originalEngine,
        ]);
        DB::purge($driver);

        return 1;
    }

    $envContents = File::get($envPath);
    $updatedEnv = preg_match('/^DB_DATABASE\s*=/m', $envContents)
        ? preg_replace('/^DB_DATABASE\s*=.*$/m', "DB_DATABASE={$name}", $envContents, 1)
        : rtrim($envContents)."\nDB_DATABASE={$name}\n";

    if (! is_string($updatedEnv) || File::put($envPath, $updatedEnv) === false) {
        $this->error('Database sudah dibuat, tetapi DB_DATABASE di .env gagal diperbarui.');

        return 1;
    }

    if ($this->call('config:clear') !== 0) {
        $this->error('DB_DATABASE sudah diperbarui, tetapi cache konfigurasi gagal dibersihkan.');

        return 1;
    }

    DB::purge($driver);

    if ($this->call('migrate', ['--force' => true]) !== 0) {
        $this->error('Database sudah dibuat, tetapi migrasi gagal. Periksa koneksi lalu jalankan php artisan migrate.');

        return 1;
    }

    if ($this->call('db:seed', ['--force' => true]) !== 0) {
        $this->error('Migrasi berhasil, tetapi seeder gagal. Periksa error di atas lalu jalankan php artisan db:seed.');

        return 1;
    }

    $this->info("Database `{$name}` siap digunakan.");

    return 0;
})->purpose('Ubah nama database, buat database, jalankan migrasi dan data awal');
