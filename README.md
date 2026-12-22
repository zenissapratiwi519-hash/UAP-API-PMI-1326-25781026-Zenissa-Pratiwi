# Aplikasi Laundry Internal — UAP Praktikum Pemrograman API (PMI 1326)

**Identitas:** Zenissa Pratiwi — MI 3A — NPM 25781026  
**Studi Kasus:** Studi Kasus 2 — Laundry (digit terakhir NPM `6 mod 5 = 1`)

Aplikasi pencatatan pelanggan, pesanan, antrean kerja aktif, dan bantuan klasifikasi catatan cucian berbasis AI (OmniRoute) untuk penggunaan internal petugas laundry. Dibangun dengan **PHP native**, **MySQL (PDO prepared statement)**, **REST API JSON**, dan antarmuka **`index.php`**.

---

## 1. Daftar Kebutuhan Aplikasi (Susunan Sendiri)

Berdasarkan keputusan akhir percakapan developer dengan pemilik dan tim laundry pada rekaman Studi Kasus 2:

### A. Kebutuhan Fungsional (Wajib Dibuat)
1. **Autentikasi Petugas Internal**
   - Aplikasi hanya dipakai oleh **4 petugas internal** menggunakan `username` dan `password` (disimpan dengan `password_hash` bcrypt, sesi login menggunakan PHP session).
   - Pelanggan **tidak** memiliki akun dan tidak memakai aplikasi.
2. **Manajemen Data Pelanggan & Riwayat**
   - Menyimpan data pelanggan: `nama`, `no_hp`, dan `alamat` (penting untuk pengantaran).
   - Identitas unik pelanggan berdasarkan **`no_hp`** (`UNIQUE`: 1 nomor HP hanya untuk 1 pelanggan, mencegah cucian tertukar antar nama yang sama).
   - Pencarian pelanggan berdasarkan `nama` atau `no_hp`.
   - Detail pelanggan menampilkan **riwayat pesanan** (tanggal/waktu pesan, paket, dan status pesanan).
3. **Manajemen Pesanan Cucian**
   - Menyimpan data pesanan: `pelanggan_id`, `berat_kg` (`> 0`), `paket` (`reguler` | `kilat`), `catatan`, `kategori_ai` (`biasa` | `noda` | `rawan_luntur`), `saran_ai`, `status` (`diterima` | `dicuci` | `disetrika` | `siap` | `diambil` | `batal`), dan `created_at`.
   - Petugas dapat mengubah status pesanan (termasuk menandai `batal` jika pelanggan membatalkan) dan mengubah/menimpa (`override`) kategori cucian kapan saja.
4. **Antrean Kerja Aktif**
   - Hanya menampilkan pesanan aktif (mengecualikan status `diambil` dan `batal`).
   - Urutan antrean: paket **`kilat` paling atas**, kemudian diurutkan berdasarkan **`created_at` paling lama dahulu (`ASC`)**.
5. **Fitur AI Analisis Catatan (OmniRoute)**
   - Backend PHP mengirim catatan cucian via cURL ke `https://omni.ib-center.com/v1/chat/completions` menggunakan API key dan model yang dibaca dari `config/secret.php` melalui `config/ai.php`.
   - Menghasilkan klasifikasi tepat satu kategori (`biasa`, `noda`, atau `rawan_luntur`) dan saran penanganan singkat.
   - Saran AI **tidak boleh menjanjikan noda pasti hilang**.
   - Hasil AI diperiksa petugas terlebih dahulu dan dapat diubah manual sebelum maupun sesudah disimpan.
   - **Fallback aman:** jika AI gagal, timeout, atau belum dikonfigurasi, API mengembalikan `fallback: true` dengan pesan yang jelas sehingga petugas tetap dapat memilih kategori manual dan menyimpan pesanan.

### B. Keputusan Fitur yang Ditolak (Tidak Dibuat)
Sesuai keputusan akhir pemilik laundry pada rekaman:
- **Poin member / 10x cuci gratis 1x** — ditolak karena margin keuntungan masih tipis.
- **Peta GPS pelacakan posisi kurir** — ditolak karena area pengantaran masih lingkup satu kampung.
- **Akses/login pelanggan** — tidak dibuat karena aplikasi khusus internal 4 petugas.

### C. Kebutuhan Non-Fungsional & Keamanan Dasar
- Seluruh query database menggunakan **PDO prepared statement**.
- API key OmniRoute hanya disimpan di `config/secret.php` (di-ignore Git, tidak pernah ditaruh di kode sumber, JavaScript browser, maupun berkas yang dikumpulkan).
- Endpoint terlindungi session autentikasi petugas (mengembalikan HTTP `401` jika belum login), validasi input ketat (`422`), pencegahan duplikasi no HP (`409`), dan penanganan galat JSON yang rapi.

---

## 2. Susunan Folder

- `database/schema.sql` — Pembuatan database `laundry_uap`, tabel `users`, `pelanggan`, `pesanan`, constraint, index, dan seed 4 akun petugas.
- `config/env.php` — Loader berkas `.env` untuk konfigurasi database dan OmniRoute.
- `config/db.php` — Session PHP, koneksi MySQL PDO, helper `json_response()` dan `json_input()`.
- `config/ai.php` — Pembaca konfigurasi OmniRoute dari `.env` (dengan fallback `config/secret.php`).
- `api/auth_check.php` — Guard session petugas (`require_auth()`).
- `api/auth_login.php` — Login (`POST`), cek sesi (`GET`), dan logout (`DELETE`).
- `api/pelanggan.php` — Cari/daftar pelanggan (`GET`), detail + riwayat (`GET ?id=`), tambah pelanggan (`POST`).
- `api/pesanan.php` — Daftar/detail pesanan (`GET`), buat pesanan (`POST`), ubah status/kategori (`PATCH`).
- `api/antrean.php` — Antrean kerja aktif (`GET`).
- `api/ai_analisis.php` — Analisis catatan cucian via OmniRoute + fallback manual (`POST`).
- `index.php` — Antarmuka petugas lengkap.

---

## 3. Prasyarat & Instalasi

### Prasyarat
- PHP 8.x dengan ekstensi `pdo_mysql` dan `curl`.
- MySQL / MariaDB (misalnya via Laragon).

### Cara Import Database (`database/schema.sql`)
**Via Terminal Laragon / Command Prompt:**
```bash
mysql -u root < "C:\laragon\www\UAP API - PMI 1326\database\schema.sql"
```
*(Tambahkan `-p` jika user `root` menggunakan password.)*

**Via HeidiSQL / phpMyAdmin:**
1. Buka HeidiSQL atau phpMyAdmin dari Laragon.
2. Pilih menu **Import** / **Load SQL file**.
3. Pilih berkas `database/schema.sql` lalu jalankan (**Execute** / **Go**).

Database default menggunakan host `127.0.0.1`, port `3306`, database `laundry_uap`, user `root`, password kosong (dapat diubah lewat environment variable `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).

### Konfigurasi `.env` & OmniRoute (Server-side Only)
Buat berkas `.env` di folder utama proyek, lalu isi konfigurasi database serta API key dan model yang diberikan di ruang ujian:

```env
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laundry_uap
DB_USERNAME=root
DB_PASSWORD=

OMNI_API_KEY=API_KEY_DARI_RUANG_UJIAN
OMNI_MODEL=NAMA_MODEL_DARI_RUANG_UJIAN
```

`.env` (dan `config/secret.php`) sudah tercatat di `.gitignore` sehingga tidak ikut dikumpulkan. Jika `.env` belum dibuat atau layanan AI bermasalah, endpoint `/api/ai_analisis.php` otomatis mengembalikan `fallback: true` agar petugas tetap dapat mengisi kategori manual.

### Akun 4 Petugas Internal
Password seluruh akun: **`petugas123`** (tersimpan sebagai bcrypt `password_hash` di tabel `users`).

| Username | Nama |
|---|---|
| `petugas1` | Petugas Satu |
| `petugas2` | Petugas Dua |
| `petugas3` | Petugas Tiga |
| `petugas4` | Petugas Empat |

---

## 4. Daftar Endpoint API

Semua endpoint memakai format JSON. Seluruh endpoint selain `auth_login.php` mewajibkan session login petugas (mengembalikan HTTP `401` `{"success":false,"error":"Autentikasi petugas diperlukan"}` jika belum login).

| No | Metode | Path | Fungsi | Contoh Request | Contoh Response |
|---|---|---|---|---|---|
| 1 | `POST` | `/api/auth_login.php` | Login petugas internal | `{"username":"petugas1","password":"petugas123"}` | `200`: `{"success":true,"petugas":{"id":1,"username":"petugas1","nama":"Petugas Satu"}}` |
| 2 | `GET` | `/api/auth_login.php` | Cek status login sesi aktif (`authenticated: true/false`) | — | `200`: `{"success":true,"authenticated":true,"petugas":{"id":1,"username":"petugas1","nama":"Petugas Satu"}}` |
| 3 | `GET` | `/api/auth_check.php` | Verifikasi sesi login wajib aktif (`401` jika belum login) | — | `200`: `{"success":true,"authenticated":true,"petugas":{"id":1,"username":"petugas1","nama":"Petugas Satu"}}` |
| 4 | `DELETE` | `/api/auth_login.php` | Logout petugas | — | `200`: `{"success":true,"message":"Logout berhasil"}` |
| 5 | `GET` | `/api/pelanggan.php?q=dewi` | Cari pelanggan berdasarkan nama atau no HP | — | `200`: `{"success":true,"data":[{"id":1,"nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5","created_at":"2026-12-20 10:00:00"}]}` |
| 6 | `GET` | `/api/pelanggan.php?id=1` | Detail pelanggan beserta riwayat pesanan | — | `200`: `{"success":true,"pelanggan":{"id":1,"nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5","created_at":"2026-12-20 10:00:00"},"riwayat":[{"id":3,"created_at":"2026-12-20 10:15:00","paket":"kilat","status":"dicuci","berat_kg":"3.50","catatan":"Kemeja kena kopi","kategori_ai":"noda","saran_ai":"..."}]}` |
| 7 | `POST` | `/api/pelanggan.php` | Tambah pelanggan baru (`409` jika `no_hp` duplikat) | `{"nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5"}` | `201`: `{"success":true,"id":1,"data":{"id":1,"nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5","created_at":"2026-12-20 10:00:00"}}` |
| 8 | `GET` | `/api/pesanan.php` | Daftar seluruh pesanan (atau `?id=1` untuk detail) | — | `200`: `{"success":true,"data":[{"id":3,"pelanggan_id":1,"pelanggan_nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5","berat_kg":"3.50","paket":"kilat","catatan":"Kemeja kena kopi","kategori_ai":"noda","saran_ai":"...","status":"diterima","created_at":"2026-12-20 10:15:00"}]}` |
| 9 | `POST` | `/api/pesanan.php` | Buat pesanan baru (`berat_kg > 0`) | `{"pelanggan_id":1,"berat_kg":3.5,"paket":"kilat","catatan":"Kemeja putih kena kopi","kategori_ai":"noda","saran_ai":"Rendam terpisah dengan pembersih noda; hasil tergantung jenis kain."}` | `201`: `{"success":true,"id":3,"data":{"id":3,"pelanggan_id":1,"pelanggan_nama":"Dewi","no_hp":"08123456789","alamat":"Jl. Melati No. 5","berat_kg":"3.50","paket":"kilat","catatan":"Kemeja putih kena kopi","kategori_ai":"noda","saran_ai":"...","status":"diterima","created_at":"2026-12-20 10:15:00"}}` |
| 10 | `PATCH` | `/api/pesanan.php` | Ubah status dan/atau override kategori pesanan | `{"id":3,"status":"dicuci"}` atau `{"id":3,"kategori_ai":"rawan_luntur"}` | `200`: `{"success":true,"data":{"id":3,"status":"dicuci","kategori_ai":"rawan_luntur",...}}` |
| 11 | `GET` | `/api/antrean.php` | Antrean kerja aktif (`status` bukan `diambil`/`batal`, `kilat` paling atas lalu `created_at ASC`) | — | `200`: `{"success":true,"data":[{"id":3,"pelanggan_nama":"Dewi","paket":"kilat","status":"dicuci","created_at":"2026-12-20 10:15:00",...}]}` |
| 12 | `POST` | `/api/ai_analisis.php` | Klasifikasi catatan & saran penanganan via OmniRoute | `{"catatan":"Kemeja putih kena kopi dan batik baru luntur"}` | **Sukses (`200`):** `{"success":true,"fallback":false,"kategori_ai":"rawan_luntur","saran_ai":"Pisahkan batik baru saat mencuci dan tangani noda kopi dengan hati-hati; hasil penghilangan noda bergantung pada bahan kain.","pesan":"Hasil AI siap diperiksa. Petugas tetap dapat mengubah kategori sebelum menyimpan pesanan."}` |

### Contoh Respons Fallback AI (`503` / `502`)
```json
{
  "success": false,
  "fallback": true,
  "error": "Layanan AI gagal dihubungi atau timeout. Silakan pilih kategori secara manual dan tetap simpan pesanan.",
  "kategori_ai": null,
  "saran_ai": null
}
```
