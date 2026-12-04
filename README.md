# Smart Home Alert 

## Tema Proyek Kolaboratif
**Tema:** IoT (Internet of Things) - Sistem Keamanan Rumah Cerdas

**Deskripsi Singkat:**
Proyek ini bertujuan untuk membangun platform sistem peringatan dini berbasis IoT yang membantu pengguna memantau keamanan rumah secara *real-time*. Landing page ini dirancang untuk memberikan kesan modern, aman, dan mudah digunakan oleh pengguna.

---

## Screenshot Antarmuka (UI)

Berikut adalah tampilan antarmuka dari proyek Smart Home Alert:

| Landing Page | Fitur |
| :---: | :---: |
| <img src="public/images/LandingPage.png" alt="Landing Page" width="400"/> | <img src="public/images/fitur.png" alt="Fitur" width="400"/> |

| Cara Kerja | Kontak |
| :---: | :---: |
| <img src="public/images/Cara_Kerja.png" alt="Cara Kerja" width="400"/> | <img src="public/images/Kontak.png" alt="Kontak" width="400"/> |

---

## Latar Belakang & Masalah

Pemilik rumah tidak selalu dapat memantau kondisi rumah secara langsung ketika sedang bepergian atau berada di luar. Risiko seperti kebakaran akibat kelalaian peralatan rumah tangga, peningkatan suhu, dan gerakan mencurigakan dapat terjadi tanpa segera diketahui. 

**Smart Home Alert** dirancang sebagai sistem peringatan dini berbasis IoT yang memanfaatkan sensor suhu dan sensor jarak untuk mendeteksi potensi bahaya, lalu memberikan notifikasi ke *smartphone* serta alarm di rumah.

### Masalah Utama yang Diselesaikan:
- **Sulit memantau rumah dari jauh:** Kondisi rumah tidak dapat dipantau secara langsung saat bepergian.
- **Terlambat mengetahui kondisi berbahaya:** Kebakaran, peningkatan suhu, atau gerakan mencurigakan diketahui saat sudah terlambat.
- **Kekhawatiran terhadap alarm palsu atau kerusakan alat:** Ragu terhadap keandalan sistem dapat mengurangi kepercayaan dan kenyamanan pengguna.

---

## Fitur Utama
- Pemantauan suhu ruangan secara *real-time*.
- Deteksi gerakan mencurigakan menggunakan sensor jarak.
- Notifikasi langsung ke *smartphone*.
- Alarm peringatan dini di rumah.

## Teknologi yang Digunakan
- **Backend:** Laravel (PHP)
- **Frontend:** HTML, CSS, JavaScript
- **Database:** PostgreSQL (Supabase)

## Tim Kolaborator ##
1. Cintya Siti Febrani (240160121016)
2. Firas Melani (240160121120)
3. Muhamad Turmuzi (240160121077) 
4. Muhammad Najriel Ramdhani (240160121084) 
5. Muhammad Zaky Rizqiansyah (240160121088)
6. Nida Nuraziza (240160121132)

## 📂 Cara Menjalankan Proyek
Butuh **PHP 8.4.1 atau lebih baru** (mengikuti `composer.lock`) dengan ekstensi `pdo_pgsql`, serta Composer.

1. `git clone https://github.com/Rielzhy/SmartHomeAlertv2` lalu `cd SmartHomeAlertv2`
2. `composer install`
3. `cp .env.example .env` lalu `php artisan key:generate`
4. Di [supabase.com](https://supabase.com) buat project, klik **Connect**, pilih **Session pooler**, salin host dan user ke `.env`, isi `DB_PASSWORD` (password database).
5. `php artisan migrate`
6. `php artisan serve --host=0.0.0.0` (agar ESP di Wi-Fi yang sama bisa mengakses)
7. Buka `http://127.0.0.1:8000`, daftar akun.

**Verifikasi email:** secara bawaan `MAIL_MAILER=log`, jadi tautan verifikasi tertulis di `storage/logs/laravel.log` (salin tautannya ke browser). Agar terkirim ke email sungguhan, isi pengaturan SMTP `MAIL_*` di `.env`.

## 🔌 Menghubungkan ESP32 / ESP8266
1. Di menu **Alat**, tambahkan alat dan salin tokennya.
2. Buka `firmware/SmartHomeAlert/SmartHomeAlert.ino`, isi Wi-Fi, `API_URL` (pakai IP laptop), dan token.
3. Upload, lalu lihat Serial Monitor (115200). Kode `201` berarti data masuk.

| Sensor | ESP32 | ESP8266 |
| --- | --- | --- |
| DHT22 data | GPIO4 | D2 |
| HC-SR04 TRIG | GPIO5 | D5 |
| HC-SR04 ECHO (lewat pembagi tegangan) | GPIO18 | D6 |
| Buzzer aktif | GPIO19 | D7 |

Uji tanpa alat:
```bash
curl -X POST http://127.0.0.1:8000/api/readings \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json" \
  -H "Content-Type: application/json" -d '{"temperature":62,"distance_cm":120}'
```

## 📱 Notifikasi
- Di dashboard, tekan **Aktifkan suara & notifikasi** (berlaku selama halaman terbuka; notifikasi browser butuh HTTPS atau localhost).
- Untuk notifikasi ke ponsel saat web tertutup: buat bot lewat @BotFather, isi `TELEGRAM_BOT_TOKEN`, kirim pesan ke bot, ambil Chat ID dari `https://api.telegram.org/bot<TOKEN>/getUpdates`, lalu simpan di menu **Alat**.

## Catatan
- Proyek ini untuk pembelajaran, **bukan pengganti detektor asap/kebakaran bersertifikat**.
- Tabel `readings` terus bertambah (sekitar 17 ribu baris per alat per hari); hapus data lama secara berkala.

---
Dibuat untuk memenuhi tugas proyek kolaboratif.