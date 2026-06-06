# Deploy api-data ke Koyeb

Dokumen ini menjelaskan setup backend Laravel `api-data` agar bisa dikonsumsi oleh aplikasi Flutter/Android.

## Stack

- Hosting backend: Koyeb Web Service, Dockerfile
- Database: Aiven MySQL Free
- Framework: Laravel 10
- Auth API: Laravel Sanctum Bearer Token

## Persiapan GitHub

Pastikan file berikut tidak ikut ter-push:

- `.env`
- `vendor/`
- `node_modules/`
- `storage/logs/*`
- `storage/framework/sessions/*`
- `storage/framework/cache/data/*`
- `*.zip`
- file khusus InfinityFree

Cek sebelum commit:

```bash
git status
```

## Environment Koyeb

Isi environment variable berikut di Koyeb:

```env
APP_NAME=GlucovaAPI
APP_ENV=production
APP_KEY=base64:ISI_DARI_php_artisan_key_generate
APP_DEBUG=false
APP_URL=https://nama-service.koyeb.app

LOG_CHANNEL=stack
LOG_LEVEL=debug

DB_CONNECTION=mysql
DB_HOST=HOST_AIVEN
DB_PORT=PORT_AIVEN
DB_DATABASE=NAMA_DATABASE_AIVEN
DB_USERNAME=USER_AIVEN
DB_PASSWORD=PASSWORD_AIVEN

CACHE_DRIVER=file
FILESYSTEM_DISK=local
QUEUE_CONNECTION=sync
SESSION_DRIVER=file
SANCTUM_STATEFUL_DOMAINS=
```

Generate `APP_KEY` dari lokal:

```bash
php artisan key:generate --show
```

## Deploy di Koyeb

1. Push project ini ke GitHub.
2. Buka Koyeb dan buat app/service baru.
3. Pilih repository GitHub project `api-data`.
4. Pilih deployment menggunakan `Dockerfile`.
5. Pilih instance `Free`.
6. Pastikan port service menggunakan `8080`.
7. Tambahkan semua environment variable.
8. Deploy.

## Migration

Setelah deploy berhasil, jalankan:

```bash
php artisan migrate --force
```

Jika perlu user admin awal, buat lewat tinker atau seeder khusus yang aman.

## Endpoint Test

Health check:

```text
GET https://nama-service.koyeb.app/api/health
```

Login:

```text
POST https://nama-service.koyeb.app/api/login
```

Register:

```text
POST https://nama-service.koyeb.app/api/register
```

Riwayat prediksi:

```text
GET https://nama-service.koyeb.app/api/health-predictions
Authorization: Bearer <token>
```

Simpan prediksi:

```text
POST https://nama-service.koyeb.app/api/health-predictions
Authorization: Bearer <token>
```

## Catatan Untuk Flutter

Base URL Flutter harus mengarah ke URL Koyeb:

```text
https://nama-service.koyeb.app
```

Semua request JSON wajib menyertakan:

```text
Accept: application/json
Content-Type: application/json
```

Endpoint yang butuh login wajib menyertakan:

```text
Authorization: Bearer <access_token>
```

