# Arunika Waluya

Sistem pendukung keputusan triase **Instalasi Gawat Darurat (IGD)** berbasis web, dengan bantuan Artificial Intelligence untuk analisis kondisi pasien dan rekomendasi tindakan awal.

![PHP](https://img.shields.io/badge/PHP-8-777BB4?logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB-4479A1?logo=mysql&logoColor=white)
![Tailwind](https://img.shields.io/badge/Tailwind-CSS-06B6D4?logo=tailwindcss&logoColor=white)
![Chart.js](https://img.shields.io/badge/Chart.js-4-FF6384?logo=chartdotjs&logoColor=white)
![AI](https://img.shields.io/badge/AI-Groq%20API-F55036)

| | |
|---|---|
| **Tugas Akhir (TA)** | XI RPL B — SMKN 1 Cimahi |
| **Penulis** | Fauzan Hafizh Firdaus (`XIRPLB_12_FauzanHafizhFirdaus`) |
| **Stack** | PHP 8 · MySQL/MariaDB · Tailwind CSS · Chart.js · Groq API |
| **Server lokal** | Laragon |

---

## Daftar Isi

1. [Latar Belakang](#1-latar-belakang)
2. [Fitur Utama](#2-fitur-utama)
3. [Teknologi](#3-teknologi)
4. [Struktur Folder](#4-struktur-folder)
5. [Cara Instalasi](#5-cara-instalasi)
6. [Cara Penggunaan — Untuk Developer / Penguji](#6-cara-penggunaan--untuk-developer--penguji)
7. [Cara Penggunaan — Untuk Tenaga Medis](#7-cara-penggunaan--untuk-tenaga-medis)
8. [Catatan Keamanan & Keterbatasan](#8-catatan-keamanan--keterbatasan)

---

## 1. Latar Belakang

Di ruang IGD, jumlah tenaga medis tidak selalu sebanding dengan jumlah pasien yang masuk. Saat antrean padat, penentuan siapa yang harus ditangani lebih dulu jadi hal paling krusial — dan kalau salah urut, nyawa taruhannya.

**Arunika Waluya** dibuat untuk membantu tenaga medis di titik itu:

- Menghitung kategori triase secara **otomatis** dari tanda-tanda vital (TTV) pasien.
- Memberi **rekomendasi tindakan pertolongan pertama** dan **analisis prediksi kondisi** dari AI.
- Menampilkan antrean pasien yang **selalu tersortir berdasarkan prioritas** dan diperbarui **real-time**.
- Memberi **alarm** ketika ada pasien yang jatuh ke kategori kritis.

Aplikasi ini bukan pengganti dokter. Posisinya adalah *decision support* — alat bantu yang mempercepat dan menstandarkan keputusan, bukan mengambil alih keputusan klinis.

---

## 2. Fitur Utama

### 2.1 Triase Otomatis

Setiap pasien yang didaftarkan langsung dihitung kategori triasenya dari 5 parameter vital:

| Parameter | Satuan |
|---|---|
| Suhu tubuh | °C |
| Saturasi oksigen (SpO2) | % |
| Tekanan darah sistolik | mmHg |
| Frekuensi nadi (HR) | bpm |
| Frekuensi napas (RR) | x/menit |

Hasilnya masuk ke salah satu dari 4 kategori (K1–K4):

| Kode | Kategori | Arti |
|---|---|---|
| K1 | **Merah / Red** | Kritis, butuh penanganan segera |
| K2 | **Kuning / Yellow** | Mendesak, perlu penanganan cepat |
| K3 | **Hijau / Green** | Tidak darurat |
| K4 | **Hitam / Black** | Meninggal / kondisi terminal |

Aturan ambang batasnya ada di `infra/triage.php` dan dipakai konsisten oleh form input, form edit, maupun mesin simulasi:

- **SpO2** — ≥95 hijau, 90–94 kuning, <90 merah, 0 hitam
- **Nadi** — 60–100 hijau, 50–59 atau 101–120 kuning, <50 atau >120 merah
- **Suhu** — 36–37,5 hijau, 35–35,9 atau 37,6–38,5 kuning, di luar itu merah
- **Sistolik** — 90–129 hijau, 80–89 atau 130–159 kuning, <80 atau ≥160 merah
- **Napas** — 12–20 hijau, 10–11 atau 21–24 kuning, <10 atau >24 merah

Kategori akhir = **kategori terburuk** dari kelima parameter. Kalau SpO2, nadi, sistolik, dan napas semuanya 0, pasien langsung masuk **Hitam**.

### 2.2 Analisis & Rekomendasi AI

Saat data pasien disimpan, aplikasi mengirim TTV + keluhan + riwayat komorbid ke **Groq API** (endpoint kompatibel OpenAI, `https://api.groq.com/openai/v1/chat/completions`) dengan prompt yang memposisikan model sebagai dokter spesialis emergensi.

AI mengembalikan JSON berisi:

1. `triage_category` — kategori triase (divalidasi ulang & dinormalisasi oleh sistem)
2. `ai_prediction` — dugaan diagnosis + alasan medis kenapa parameter tersebut berbahaya
3. `first_aid_recommendation` — instruksi pertolongan pertama berupa poin bernomor

Ketiganya disimpan ke tabel `examination` dan ditampilkan di panel **AI Clinical Assessment & First Aid** pada menu detail pasien.

Selain analisis awal, ada juga **analisis lanjutan**: ketika kondisi pasien berubah menjadi kritis (dari bukan-Red menjadi Red), sistem memanggil AI lagi dengan menyertakan hasil analisis sebelumnya, sehingga narasinya berbentuk *"dari dugaan sebelumnya (...), dengan TTV saat ini (...) kondisi memburuk sehingga..."* — bukan mengulang analisis dari nol.

### 2.3 Telemetri & Chart Real-Time

Panel kiri menampilkan monitor pasien terpilih:

- Nama pasien + 4 kartu vital (suhu, SpO2, tensi, nadi/napas)
- Dua grafik Chart.js: **Oksigen & Jantung** (SpO2, nadi) dan **Tensi & Suhu** (sistolik, diastolik, suhu)
- Grafik menyimpan 10 titik terakhir, jadi tren kondisi tetap kelihatan

### 2.4 Simulasi Kondisi Pasien

Untuk keperluan demo dan pengujian tanpa harus menunggu pasien sungguhan, tersedia 4 tombol simulasi:

| Tombol | Efek |
|---|---|
| **Kritis** | TTV memburuk bertahap (suhu naik, SpO2 turun, tensi & nadi naik) |
| **Darurat** | TTV diarahkan ke kondisi kuning (suhu 38, SpO2 92, tensi 145/95) |
| **Membaik** | TTV diarahkan kembali ke nilai normal |
| **Wafat** | SpO2, nadi, tensi, napas turun menuju 0 |

Simulasi berjalan tiap 800 ms. Setiap 5 tick, kondisi dikirim ke server untuk dihitung ulang triasenya dan dicatat ke tabel `log`. Tombol simulasi bisa dijeda (berubah jadi **Pause**) dengan klik ulang.

### 2.5 Panel Antrean Prioritas

Panel kanan berisi daftar pasien aktif, **disortir otomatis** dengan urutan `Red → Yellow → Green → Black`, lalu berdasarkan waktu masuk terbaru. Daftar di-*refresh* otomatis tiap 5 detik, jadi begitu ada pasien baru atau kategori pasien berubah, urutannya langsung ikut bergeser tanpa reload halaman.

Tiap kartu pasien menampilkan: kategori (K1–K4), nama + usia, keluhan, tensi, SpO2, serta tombol **MONITOR** dan **DETAIL**.

### 2.6 Pencarian

Kolom pencarian di atas antrean bisa mencari berdasarkan **nama pasien, keluhan, atau kategori triase**. Mendukung multi-kata (setiap kata harus cocok, mirip perilaku *AND*), dan ada tombol clear untuk mereset pencarian.

### 2.7 Detail Pasien & Log Riwayat

Tombol **DETAIL** membuka panel detail yang berisi:

- Keluhan & gejala utama
- Riwayat penyakit / komorbid
- Hasil analisis AI + rekomendasi pertolongan pertama
- **Log & Riwayat Kondisi Pasien** — tabel kronologis (terbaru di atas) berisi waktu, kondisi, suhu, SpO2, tensi, nadi, dan napas

Log ini yang bikin kondisi pasien beberapa waktu ke belakang bisa ditelusuri, bukan cuma nilai terakhir.

### 2.8 Aksi pada Pasien

Di panel detail tersedia:

- **Ubah** — edit identitas dan seluruh TTV. Setelah disimpan, triase dihitung ulang dan satu baris log baru ditambahkan.
- **Ubah status** — dropdown `Waiting → Proses → Selesai → Rujuk` (default pasien baru: `Waiting`).
- **Export PDF** — mencetak ringkasan detail pasien lewat html2pdf.
- **Hapus** — soft delete.

### 2.9 Soft Delete

Tombol hapus **tidak** menjalankan `DELETE FROM`. Yang terjadi hanyalah:

```sql
UPDATE examination SET is_active = 0 WHERE id_patient = ?
```

Alasannya: **data pasien itu penting**. Rekam medis bisa dibutuhkan lagi untuk audit, rujukan, klaim, atau tindak lanjut. Menghapus permanen berarti kehilangan jejak yang tidak bisa dikembalikan. Dengan `is_active = 0`, data "hilang" dari antrean (semua query antrean memfilter `is_active = 1`) tapi tetap utuh di database dan bisa dipulihkan kapan saja.

### 2.10 Alerting Pasien Kritis

Kalau simulasi mendorong pasien ke kategori **Red** (dan sebelumnya bukan Red), sistem:

1. Memutar **bunyi alarm** (Web Audio API, nada 880 Hz berulang tiap 800 ms, maksimal 5 detik)
2. Menampilkan **popup peringatan** berisi nama pasien: *"Pasien [nama] dalam kondisi Kritis! Segera berikan penanganan."*

Popup tidak bisa ditutup lewat klik luar atau tombol Escape — harus dikonfirmasi sadar, supaya tidak terlewat.

### 2.11 Lain-lain

- Login dokter dengan session PHP, proteksi `auth_require()` di halaman utama, dan pengecekan status login saat tombol *back* browser dipakai.
- Seluruh endpoint di `src/controllers/` diproteksi sesi: request tanpa login dibalas **401 + JSON**, lalu halaman otomatis kembali ke `login.php`.
- Jam WIB real-time di header.
- Statistik total & per kategori triase di subnav, refresh tiap 5 detik.
- Tampilan dark mode, font Fraunces + Inter + JetBrains Mono, aksen biru editorial.

---

## 3. Teknologi

| Bagian | Teknologi |
|---|---|
| Backend | PHP 8 (mysqli, prepared statement, session) |
| Database | MySQL / MariaDB (`arunika_waluya`) |
| Frontend | HTML, Tailwind CSS (CDN), JavaScript vanilla |
| Grafik | Chart.js |
| Notifikasi/konfirmasi | SweetAlert2 |
| Export PDF | html2pdf.js |
| AI | Groq API (model Qwen, response format JSON) |
| Server lokal | Laragon |

---

## 4. Struktur Folder

```
Arunika Waluya/
├── index.php                  # Halaman utama (dashboard IGD)
├── login.php                  # Halaman login dokter
├── logout.php                 # Hapus session, balik ke login
├── .env.example               # Contoh isi API key, copy jadi .env
├── package.json               # Dependency npm (sweetalert2)
├── package-lock.json
│
├── infra/
│   ├── auth.php               # Session, cek akun, login/logout helper
│   ├── auth_status.php        # Endpoint JSON status login (untuk cek tombol back)
│   ├── triage.php             # Aturan ambang batas triase (inti logika K1-K4)
│   └── connect/connect.php    # Koneksi mysqli ke database
│
├── src/
│   ├── controllers/
│   │   ├── form-controller.php        # Simpan pasien baru + panggil AI awal
│   │   ├── parameter-controller.php   # Hitung ulang triase saat simulasi + AI lanjutan
│   │   ├── update_data-controller.php # Simpan TTV hasil simulasi + log
│   │   ├── edit-controller.php        # Edit data pasien (validasi + log)
│   │   ├── status-controller.php      # Ubah status Waiting/Proses/Selesai/Rujuk
│   │   ├── delete-controller.php      # Soft delete (is_active = 0)
│   │   ├── detail-controller.php      # Data detail pasien + log + nama akun
│   │   ├── priority-controller.php    # Antrean pasien aktif, tersortir prioritas
│   │   ├── triase-controller.php      # Statistik jumlah per kategori
│   │   └── ai-controller.php          # Pemanggilan AI untuk analisis lanjutan
│   │
│   ├── js/
│   │   ├── priority.js         # Render antrean, search, pagination, auto-refresh
│   │   ├── chart.js            # Chart, monitor, simulasi, alarm, sinkron DB
│   │   ├── detail.js           # Detail, log, edit, status, hapus, export PDF
│   │   ├── btn-tambah.js       # Modal tambah data + submit ke form-controller
│   │   ├── triase-calculate.js # Statistik triase di subnav
│   │   └── live-clock.js       # Jam WIB
│   │
│   ├── views/
│   │   ├── layouts/            # header, subnav, content, footer, menu
│   │   └── pages/              # chart, priority, detail, edit, form, logs
│   │
│   └── vendor/                 # jQuery & Select2 (lokal)
│
└── assets/
```

---

## 5. Cara Instalasi

1. **Copy project** ke folder Laragon, misalnya `C:\Laragon\www\Arunika Waluya`.
2. **Start Laragon** (Apache + MySQL).
3. **Import database**:
   - Buka phpMyAdmin / HeidiSQL, buat database `arunika_waluya`, lalu import `DB - Arunika Waluya.sql`, **atau**
   - lewat terminal: `mysql -u root arunika_waluya < "DB - Arunika Waluya.sql"`
4. **Sesuaikan koneksi** di `infra/connect/connect.php` kalau user/password MySQL berbeda dari default (`root`, tanpa password).
5. **Siapkan API key AI**: copy `.env.example` jadi `.env` di root project, lalu isi key-nya

   ```
   API_KEY_GROQ=isi_api_key_groq_kamu
   ```

   Key bisa didapat dari console.groq.com. Tanpa key, aplikasi tetap jalan tapi analisis AI akan gagal dan memakai fallback (`AI gagal menganalisis.` / `Ikuti SOP medis.`).
6. **Buka** `http://arunika-waluya.test` atau `http://localhost/Arunika%20Waluya/`.
7. **Login** pakai akun demo: username **`demo`**, password **`demo`**. Akun seed lain (`Fauzan`) juga memakai password yang sama.

   Password tersimpan sebagai hash SHA-256, jadi kalau mau mengganti, hitung hash-nya dulu:

   ```sql
   UPDATE account SET password = SHA2('password_baru', 256) WHERE name = 'demo';
   ```

> Aplikasi butuh koneksi internet karena Tailwind, Chart.js, SweetAlert2, html2pdf, dan Groq API dimuat dari CDN/online.

---

## 6. Cara Penggunaan — Untuk Developer / Penguji

1. Login, lalu dashboard akan menampilkan panel telemetri (kiri) dan antrean prioritas (kanan).
2. Klik **Tambah Data** di subnav → isi nama, usia, jenis kelamin, keluhan, komorbid, dan 5 TTV → submit. Data masuk ke `patient` + `examination` + `log`, dan AI langsung menganalisis kondisi awal.
3. Di kartu antrean, klik **MONITOR** untuk memasang pasien ke panel telemetri, atau **DETAIL** untuk melihat ringkasan + log.
4. Di panel telemetri, tekan **Kritis / Darurat / Membaik / Wafat** untuk menguji perilaku sistem. Perhatikan: grafik bergerak, kartu antrean berpindah posisi (karena kategori berubah), dan popup alarm muncul saat pasien menjadi Red.
5. Cek tabel `log` di database setelah simulasi berjalan — akan ada baris baru setiap 5 tick.
6. Di panel detail, coba **Ubah**, ubah dropdown **status**, **Export PDF**, dan **Hapus**. Setelah hapus, cek `SELECT * FROM examination` → barisnya masih ada dengan `is_active = 0`, tapi hilang dari antrean.
7. Untuk menguji AI tanpa kuota, kosongkan `.env` sementara dan pastikan aplikasi tetap tidak crash (fallback text muncul).

**Tips pengujian:** buka dashboard di dua tab — tab A untuk simulasi, tab B untuk melihat antrean ikut berubah dalam 5 detik.

---

## 7. Cara Penggunaan — Untuk Tenaga Medis

### 7.1 Menyiapkan monitor di bed pasien

1. Buka browser di komputer/monitor yang ada di sisi bed pasien.
2. Masuk ke alamat aplikasi, lalu login dengan akun dokter yang bertugas.
3. Layar akan menampilkan dua panel: **Telemetri & Real-Time** di kiri, **Antrean Pasien IGD Prioritas** di kanan.
4. Biarkan halaman tetap terbuka. Antrean, statistik, dan jam berjalan otomatis — tidak perlu refresh manual.

### 7.2 Memasang pasien ke monitor

1. Cari pasien di kolom pencarian (cukup ketik sebagian nama atau keluhannya).
2. Klik tombol **MONITOR** pada kartu pasien.
3. Nama pasien muncul di panel telemetri, dan grafik langsung terisi nilai awal TTV-nya.

### 7.3 Membaca panel telemetri

- Empat kartu di tengah: **Suhu**, **SpO2**, **Tensi**, **Nadi/Napas**. SpO2 ditandai merah kalau angkanya mengkhawatirkan.
- Grafik **Oksigen & Jantung**: garis merah = SpO2, hijau = nadi.
- Grafik **Tensi & Suhu**: kuning putus-putus = sistolik, ungu = diastolik, biru = suhu.
- Perhatikan **arah tren**, bukan cuma angka terakhir. SpO2 yang turun terus dalam beberapa titik lebih penting daripada satu angka rendah yang stabil.

### 7.4 Menangani alarm

Kalau muncul popup merah bertuliskan *"Pasien [nama] dalam kondisi Kritis!"* disertai bunyi alarm:

1. Baca nama pasiennya.
2. Tutup popup dengan **Ok** (alarm berhenti otomatis).
3. Segera cek pasien tersebut secara langsung — alarm ini penanda, bukan diagnosis.

### 7.5 Melihat detail dan riwayat

1. Klik **DETAIL** pada kartu pasien.
2. Panel detail menampilkan keluhan, komorbid, analisis AI, dan rekomendasi pertolongan pertama.
3. Scroll ke bawah untuk tabel **Log & Riwayat Kondisi Pasien** — di situ terlihat kondisi pasien beberapa waktu ke belakang beserta waktunya. Berguna saat serah terima shift atau saat melapor ke dokter jaga.

### 7.6 Memperbarui data dan status pasien

- **Ubah** — dipakai kalau ada data yang salah input atau kondisi pasien berubah dan TTV perlu dikoreksi. Triase akan dihitung ulang otomatis.
- **Dropdown status** — tandai perjalanan pasien: `Waiting` (menunggu) → `Proses` (sedang ditangani) → `Selesai` (tuntas) atau `Rujuk` (dirujuk ke fasilitas lain).
- **Export PDF** — untuk mencetak ringkasan kondisi pasien bila diperlukan.

### 7.7 Alur singkat sehari-hari

```
Pasien datang
   → Tambah Data (isi TTV + keluhan)
   → sistem tentukan K1-K4 + AI beri analisis & saran tindakan
   → pasien muncul di antrean sesuai prioritas
   → klik MONITOR untuk pantau di bed
   → kondisi berubah? alarm berbunyi, kartu naik/turun posisi
   → klik DETAIL untuk lihat riwayat & saran AI
   → ubah status: Proses → Selesai / Rujuk
```

---

## 8. Catatan Keamanan & Keterbatasan

Ini proyek pembelajaran, jadi ada beberapa hal yang **belum** production-ready:

- API key disimpan di `.env` dan dibaca lewat `parse_ini_file()`; `.env` sudah masuk `.gitignore`, dan yang ikut ke repo hanya `.env.example` berisi placeholder.
- Password akun disimpan sebagai SHA-256 tanpa salt. Untuk produksi sebaiknya pakai `password_hash()` / `password_verify()`.
- Belum ada rate limit / penanganan kuota untuk pemanggilan AI.
- Data pasien di database adalah data uji, bukan data pasien sungguhan.
- Simulasi TTV adalah data buatan untuk demo, bukan pembacaan alat medis.

---

© 2026 Arunika Waluya — Fauzan Hafizh Firdaus, XI RPL B, SMKN 1 Cimahi.
