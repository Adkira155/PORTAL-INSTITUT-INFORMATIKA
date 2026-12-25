# Prompt Deploy untuk OpenCode (Absen 14)

Jalankan setelah semua test lulus. Jangan pernah menempel password atau key ke dalam prompt.

## D1. Kesiapan PostgreSQL
```
Periksa migration, seeder, dan query agar jalan di PostgreSQL: DB::raw khusus MySQL,
perbedaan huruf besar/kecil pada LIKE, groupBy, boolean, dan urutan data.
Daftar temuan dulu, lalu perbaiki. Pastikan config/database.php membaca DB_URL dan DB_SSLMODE.
```

## D2. Supabase Storage
```
Pasang league/flysystem-aws-s3-v3. Pastikan semua unggahan dan URL gambar memakai disk default
(Storage::url), sehingga lokal memakai disk public dan online memakai s3 (Supabase Storage).
Disk s3 membaca AWS_ACCESS_KEY_ID, AWS_SECRET_ACCESS_KEY, AWS_DEFAULT_REGION, AWS_BUCKET,
AWS_ENDPOINT, AWS_URL, AWS_USE_PATH_STYLE_ENDPOINT. Tambahkan namanya ke .env.example tanpa nilai.
```

## D3. Berkas deploy Vercel
```
Ikuti panduan resmi https://vercel.com/kb/guide/laravel-php-with-docker.
Buat Dockerfile.vercel (FrankenPHP PHP 8.4), Caddyfile, .dockerignore, dan vercel.json
(service runtime container, entrypoint Dockerfile.vercel). Tambahan yang wajib:
- stage Node untuk npm ci dan npm run build, lalu salin public/build ke image;
- ekstensi pdo_pgsql;
- trust proxies di bootstrap/app.php agar URL aset memakai https;
- jangan menjalankan config:cache saat build dan jangan migrate saat container start;
- tidak ada file .env di dalam image.
Jelaskan setiap baris Dockerfile dengan bahasa sederhana.
```

## D4. Pemeriksaan rahasia
```
Tanpa membuka .env, periksa file yang dilacak Git dan riwayat commit dari password, key, atau token.
Laporkan lokasinya saja tanpa menampilkan nilainya.
```
