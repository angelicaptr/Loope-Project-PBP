# 🧶 LOOPE: E-COMMERCE RAJUT UNTUK MEMBANTU UMKM MERAJUT

Proyek ini adalah platform e-commerce rajut yang bertujuan untuk membantu Usaha Mikro, Kecil, dan Menengah (UMKM) rajut. Proyek ini merupakan Tugas Pemrograman Berbasis Platform.

## 🧑‍💻 Tim Pengembang

* Ananda Rachmawati Purwanto
* Angelica Putri Andrea S.
* Benjamin Hamonangan Tua
* Ahmad Rafi Alhammam
* Muhammad Daffa Arrosyid

---

## 🛠️ Kebutuhan Sistem

Pastikan sistem Anda memenuhi persyaratan minimum berikut untuk menjalankan aplikasi:
* PHP $\ge 8.2$
* Composer $\ge 2.7$
* Node.js $\ge 18$
* MySQL $\ge 8.0$
* Web Server: Laragon/XAMPP

---

## 🚀 Langkah Instalasi dan Konfigurasi (Menggunakan Laragon)

1.  **Penyiapan File Proyek**
    * Ekstrak file website loope ke dalam direktori `www` pada folder instalasi Laragon, yang berfungsi sebagai document root dari web server.
2.  **Aktivasi Server Lokal**
    * Jalankan aplikasi Laragon, kemudian semua layanan (Apache/Nginx, MySQL) diaktifkan dengan menekan tombol "Start All".
3.  **Navigasi Terminal**
    * Buka Terminal Laragon dan arahkan ke direktori proyek (`cd nama-proyek`).
4.  **Instalasi Dependensi**
    * Instal dependensi untuk PHP dan JavaScript secara berurutan:
        ```bash
        composer install
        npm install
        ```
5.  **Konfigurasi Proyek**
    * Kunci aplikasi digenerasi dan database disiapkan dengan perintah:
        ```bash
        php artisan key:generate
        php artisan migrate
        php artisan db:seed
        ```
6.  **Menjalankan Server**
    * Aplikasi dijalankan dengan membuka dua terminal:
    * Terminal pertama untuk backend: `php artisan serve`
    * Terminal kedua untuk frontend: `npm run dev`

---

## 🔑 Informasi Login

Untuk masuk, klik tombol "Masuk".

| Peran | Email | Password |
| :--- | :--- | :--- |
| **Admin** | `admin@loope.id` | `admin123` |
| **Pengguna** | `user@loope.id` | `user12345` |

Anda dapat masuk akun melalui halaman **Masuk Akun** atau membuat akun baru di halaman **Daftar Akun**.

---

## 🔗 Link Program

* **Link File Program**: `https://bit.ly/ProjectLoope_2A`
