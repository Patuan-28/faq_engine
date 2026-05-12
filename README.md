# IT Support FAQ Engine

Proyek ini adalah sistem asisten cerdas (chatbot/FAQ) untuk departemen IT Support. Sistem ini dibangun dengan arsitektur **Microservices** menggunakan **Docker Compose**, yang menggabungkan antarmuka Web (PHP + Nginx), Database (MariaDB), dan layanan Machine Learning cerdas berbasis Flask API (Python).

## Arsitektur
* **Web (Nginx + PHP)**: Berjalan di port `8070`. Berisi UI utama untuk mencari solusi IT.
* **Database (MariaDB)**: Berjalan di background. Menyimpan riwayat pencarian dan data latih (*training data*) untuk model ML.
* **Database Manager (phpMyAdmin)**: Berjalan di port `8071`. Digunakan untuk menambah atau mengedit data latih secara manual.
* **ML API (Python/Flask)**: Berjalan di port `5000`. Bertugas memprediksi keluhan user menggunakan algoritma klasifikasi *Scikit-learn*.

---

## Prasyarat
Sebelum menjalankan proyek ini di laptop/komputer lain, pastikan Anda telah menginstal:
1. **Docker Desktop** (untuk Windows/Mac) atau **Docker Engine** (untuk Linux).
2. **Git** (Opsional, jika mendistribusikan kode lewat repositori Git).

Pastikan Docker sudah berstatus **Running** sebelum melangkah ke tahap berikutnya.

---

## Cara Menjalankan Aplikasi

**Langkah 1: Siapkan Folder Proyek**
Pastikan seluruh file proyek ini (termasuk folder `src`, `ml`, `php`, `nginx`, `dbsql`, dan `docker-compose.yml`) berada dalam satu folder utama. Buka terminal (Command Prompt / PowerShell / Git Bash) dan arahkan (*cd*) ke folder utama proyek tersebut.

**Langkah 2: Bangun dan Jalankan Wadah (Containers)**
Ketikkan perintah berikut di terminal:
```bash
docker compose up -d --build
```
*Catatan: Proses ini akan mengunduh beberapa dependensi sistem dan image Docker (seperti PHP, Nginx, Python, dan MariaDB). Proses pertama kali mungkin memakan waktu beberapa menit tergantung pada kecepatan internet Anda.*

**Langkah 3: Akses Layanan**
Setelah perintah di atas selesai dan terminal kembali aktif, Anda bisa langsung mengakses layanan melalui browser:

1. **Aplikasi Web Utama (Pencari Solusi):**
   👉 [http://localhost:8070](http://localhost:8070)
2. **Manajemen Database (phpMyAdmin):**
   👉 [http://localhost:8071](http://localhost:8071)
   *(Login dengan Username: `root` dan Password: `faq_root`)*

---

## Cara Menambah Pengetahuan (Retrain Model)

Model Machine Learning di aplikasi ini dapat belajar secara dinamis tanpa perlu mengubah kode sumber (coding).

1. Buka **phpMyAdmin** ([http://localhost:8071](http://localhost:8071)).
2. Di sebelah kiri, pilih database `faq_db`, lalu klik tabel `faq_training_data`.
3. Tambahkan (Insert) baris baru yang berisi `text` (contoh keluhan/pertanyaan) dan `label` (kategori masalah).
4. Buka kembali **Aplikasi Web Utama** ([http://localhost:8070](http://localhost:8070)).
5. Klik tombol **"🔄 Latih Ulang Model (Sync)"**.
6. Model akan otomatis menarik data terbaru dari tabel Anda dan mengupdate otak kecerdasannya seketika!

---

## Cara Mematikan Aplikasi
Jika Anda ingin berhenti menggunakan aplikasi dan menghemat memori laptop, buka terminal di folder proyek ini dan jalankan perintah:
```bash
docker compose down
```
Ini akan mematikan semua container tanpa menghapus data Anda (karena data database tersimpan aman di direktori *volume* docker). Jika ingin menyalakannya lagi nanti, cukup ketik `docker compose up -d`.
