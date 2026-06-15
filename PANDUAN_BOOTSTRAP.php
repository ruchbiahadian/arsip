<?php
// ─── PANDUAN: Tambahkan ini ke bootstrap/app.php ───────────────
//
// File bootstrap/app.php di Laravel 11 perlu di-update untuk:
// 1. Mendaftarkan Artisan command scheduler
// 2. Pastikan middleware 'guest' bekerja untuk redirect ke /login
//
// Buka file bootstrap/app.php di project Anda, lalu:
//
// return Application::configure(basePath: dirname(__DIR__))
//     ->withRouting(
//         web: __DIR__.'/../routes/web.php',
//         commands: __DIR__.'/../routes/console.php',
//         health: '/up',
//     )
//     ->withMiddleware(function (Middleware $middleware) {
//         // Redirect guest ke /login (bukan /login default Fortify)
//         $middleware->redirectGuestsTo('/login');
//         $middleware->redirectUsersTo('/');
//     })
//     ->withCommands([
//         \App\Console\Commands\UpdateStatusPeminjaman::class,
//     ])
//     ->withExceptions(function (Exceptions $exceptions) {
//         //
//     })->create();
//
// ─── CATATAN ───────────────────────────────────────────────────
// Jika Anda sudah install Laravel Breeze sebelumnya, file
// routes/auth.php sudah ada dan mungkin bentrok.
// Dalam hal itu, cukup HAPUS isi Breeze di routes/auth.php
// dan ganti dengan isi file routes/auth.php dari paket ini.
