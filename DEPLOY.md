# Menjalankan Smart Home Alert secara online (Supabase + Render)

Database: Supabase Postgres (proyek "Smart home alert", sudah aktif).
Aplikasi Laravel: di-host di Render lewat `Dockerfile` + `render.yaml` (bisa diganti host lain yang mendukung Docker).

## 1. Salin file ke repo
Salin isi paket ini ke root repo `SmartHomeAlert`, timpa file yang namanya sama.

## 2. Ambil kredensial database
Supabase Dashboard → proyek → **Connect** → **Session pooler**.
Pakai Session pooler, bukan "Direct connection": host langsung Supabase hanya IPv6 dan banyak hosting gratis tidak bisa menjangkaunya.
- `DB_HOST` = host pooler
- `DB_USERNAME` = `postgres.<project-ref>`
- `DB_PASSWORD` = password database proyek
- `DB_PORT` = 5432, `DB_DATABASE` = postgres, `DB_SSLMODE` = require

## 3. Migrasi (membuat semua tabel + RLS)
Dari lokal, dengan `.env` berisi kredensial di atas:

    php artisan migrate

Saat ini database Supabase baru punya sebagian tabel (belum ada `devices`, `readings`, `alerts`, dan RLS belum aktif di 9 tabel).
Migrasi Laravel menyelesaikan keduanya, termasuk `emergency_contacts` yang baru. Jangan membuat tabel manual lewat SQL editor, nanti bentrok dengan tabel `migrations`.

## 4. Deploy di Render
1. New → Blueprint → pilih repo (membaca `render.yaml`).
2. Isi env yang bertanda `sync: false`:
   - `APP_KEY` → hasil `php artisan key:generate --show`
   - `APP_URL` → URL Render, contoh `https://smart-home-alert.onrender.com`
   - `DB_HOST`, `DB_USERNAME`, `DB_PASSWORD` → dari langkah 2
   - `TELEGRAM_BOT_TOKEN` (opsional)
3. Email verifikasi butuh SMTP sungguhan (`MAIL_*`); dengan `MAIL_MAILER=log` tautan hanya masuk log.

## 5. Arahkan ESP32
Ubah URL API di firmware ke `https://<app-render>/api/...` (sama seperti rute lama, hanya domain berubah).
Plan gratis Render tidur saat tidak ada trafik; kiriman pertama dari ESP32 membangunkannya (butuh puluhan detik).

## Foto hero Beranda
Taruh foto rumah di `public/images/hero-house.jpg`. Tanpa file itu, hero memakai gradasi malam.
