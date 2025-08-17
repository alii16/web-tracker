
# 📌 Sistem Pelacakan & Dashboard Web

Sebuah sistem pelacakan dan monitoring berbasis web yang dibangun dengan **PHP**, **MySQL**, dan **JavaScript**.  
Proyek ini menyediakan dashboard interaktif untuk menampilkan data lokasi, aktivitas, serta statistik secara real-time.

---

## ✨ Fitur

- 📊 **Dashboard Interaktif** – Menampilkan statistik utama dan log aktivitas.  
- 📍 **Pelacakan Lokasi** – Mengambil serta menampilkan data lokasi secara dinamis.  
- 🔎 **Detail Data** – Menyediakan informasi detail untuk setiap item/aktivitas.  
- ⏱ **Aktivitas Terbaru** – Menampilkan log aktivitas terakhir secara real-time.  
- 📈 **Visualisasi Data** – Grafik dan chart dinamis untuk analisis.  
- ⚡ **Dukungan AJAX** – Update data cepat tanpa perlu reload halaman.  

---

## 📂 Struktur Proyek

```bash
├── config.php              # Konfigurasi database
├── index.php               # Halaman utama (landing page)
├── dashboard.php           # Tampilan dashboard
├── track.php               # Halaman pelacakan
├── process_track.php       # Proses pelacakan
├── get_chart_data.php      # Endpoint untuk data chart
├── get_detail.php          # Endpoint untuk detail informasi
├── get_last_activity.php   # Endpoint untuk aktivitas terakhir
├── get_locations.php       # Endpoint untuk data lokasi
````

---

## ⚙️ Instalasi & Setup

### 1. Clone Repository

```bash
git clone https://github.com/username/nama-repo.git
cd nama-repo
```

### 2. Setup Database

* Import file SQL yang sudah disediakan ke MySQL.
* Sesuaikan kredensial database di file `config.php`.

### 3. Jalankan Aplikasi

* Letakkan folder proyek di direktori server web (`htdocs` untuk XAMPP atau `www` untuk Laragon).
* Jalankan **Apache & MySQL**.
* Akses melalui browser:

  ```
  http://localhost/nama-repo
  ```

## 🛠️ Teknologi yang Digunakan

* **Frontend**: HTML5, CSS3, JavaScript (AJAX)
* **Backend**: PHP 8+
* **Database**: MySQL
* **Visualisasi**: Chart.js / JavaScript Kustom

## 📸 Tangkapan Layar *(Opsional)*

> Sertakan screenshot dashboard dan halaman tracking di sini agar README lebih menarik.

## 👨‍💻 Pengembang

* Dibuat oleh **[Alii](https://github.com/your-username)**
* Instagram: [@aliiwithahoodie](https://instagram.com/aliiwithahoodie)
* Portofolio: [alii16.github.io/portfolio-me](https://alii16.github.io/portfolio-me)

## 📜 Lisensi

Proyek ini dilisensikan di bawah **MIT License** – bebas digunakan dan dimodifikasi untuk keperluan pribadi maupun komersial.


