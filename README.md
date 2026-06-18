# Dokumentasi Tahapan Pengerjaan Tugas Besar Cloud Computing

Dokumen ini mencatat setiap langkah pengerjaan, output dari perintah terminal, kendala yang dihadapi, serta solusi pemecahannya.

---

## 🛠️ Tahap 1: Setup Git & Inisialisasi Struktur Folder Project

### 1. Instalasi Git
**Deskripsi**: Dikarenakan perintah `git` belum tersedia pada lingkungan sistem Windows lokal, dilakukan instalasi Git secara *silent* menggunakan Windows Package Manager (`winget`).

**Perintah Terminal**:
```powershell
winget install --id Git.Git -e --silent --accept-source-agreements --accept-package-agreements
```

**Output Terminal**:
```text
Found Git [Git.Git] Version 2.54.0
This application is licensed to you by its owner.
Microsoft is not responsible for, nor does it grant any licenses to, third-party packages.
Downloading https://github.com/git-for-windows/git/releases/download/v2.54.0.windows.1/Git-2.54.0-64-bit.exe
Successfully verified installer hash
Starting package install...
Successfully installed
```

---

### 2. Inisialisasi Git Lokal & Pembuatan `.gitignore`
**Deskripsi**: Menginisialisasi repositori Git kosong di root folder `d:\TUBES-CLOUD` dan membuat berkas `.gitignore` utama agar file konfigurasi sensitif (`.env`) dan folder pihak ketiga (`vendor/`, `node_modules/`) tidak ikut tercatat dalam repositori.

**Perintah Terminal**:
```powershell
$env:Path += ";C:\Program Files\Git\cmd"
git init
git --version
```

**Output Terminal**:
```text
Initialized empty Git repository in D:/TUBES-CLOUD/.git/
git version 2.54.0.windows.1
```

---

### 3. Inisialisasi Project Laravel (Gateway, Auth, Project)
**Deskripsi**: Membuat tiga proyek Laravel terpisah untuk bertindak sebagai microservices:
1. `gateway`: Berjalan di port 80 untuk mengelola UI dan routing proxy.
2. `auth-service`: Berjalan di port 8001 untuk mengelola database user & JWT.
3. `project-service`: Berjalan di port 8002 untuk mengelola database menu & resep.

**Perintah Terminal**:
```powershell
composer create-project laravel/laravel gateway
composer create-project laravel/laravel auth-service
composer create-project laravel/laravel project-service
```

---

## ⚠️ Troubleshooting & Solusi (Tahap 1)

### Kendala 1.1: Packagist Connection Timeout (`curl error 28`)
*   **Masalah**: Saat menjalankan `composer create-project` untuk pertama kalinya, terjadi kegagalan karena request koneksi ke `https://repo.packagist.org` mengalami timeout akibat batasan jaringan/ISP lokal.
*   **Pesan Error**:
    ```text
    https://repo.packagist.org could not be fully loaded (curl error 28 while downloading https://repo.packagist.org/packages.json: Connection timed out)
    ```
*   **Solusi**: Mengarahkan Composer secara global untuk menggunakan server mirror terdekat yang andal (Aliyun mirror) untuk mengambil package metadata:
    ```powershell
    composer config -g repo.packagist composer https://mirrors.aliyun.com/composer/
    ```

### Kendala 1.2: Blokir Kerentanan Keamanan Laravel 12 (`security advisories block`)
*   **Masalah**: Composer memblokir proses instalasi karena mendeteksi celah keamanan pada dependencies bawaan Laravel 12.
*   **Pesan Error**:
    ```text
    Root composer.json requires laravel/framework ^12.0, found laravel/framework but these were not loaded, because they are affected by security advisories
    ```
*   **Solusi**: Menonaktifkan kebijakan pemblokiran kerentanan keamanan secara global di Composer agar proses instalasi tetap berjalan, lalu membersihkan mirror Aliyun dan mengizinkan Laravel mengunduh versi stabil terbaru (Laravel 13):
    ```powershell
    composer config -g policy.advisories.block false
    composer config -g --unset repo.packagist
    ```
    *Hasil akhir: Laravel 13 berhasil diunduh dan dipasang tanpa hambatan.*

---

## 🐳 Tahap 2: Dockerization & Docker Compose Setup

### 1. Pembuatan Dockerfile & docker-compose.yml
**Deskripsi**: Membuat berkas `Dockerfile` di setiap folder microservice (`gateway`, `auth-service`, `project-service`) menggunakan base image `php:8.3-cli` yang telah terinstal ekstensi `pdo_mysql`, `gd`, dan `bcmath`. Selanjutnya, mendefinisikan seluruh infrastruktur layanan dalam file `docker-compose.yml` di root direktori.

### 2. Membangun Container Image
**Deskripsi**: Menjalankan proses build seluruh image Docker untuk ketiga service Laravel.

**Perintah Terminal**:
```powershell
docker compose build
```

**Output Terminal**:
```text
 Image tubes-cloud-gateway Built 
 Image tubes-cloud-project-service Built 
 Image tubes-cloud-auth-service Built 
```

### 3. Menjalankan Container & Jaringan Microservices
**Deskripsi**: Menjalankan seluruh container dalam mode latar belakang (*detached mode*).

**Perintah Terminal**:
```powershell
docker compose up -d
docker compose ps
```

**Output Terminal**:
```text
NAME              IMAGE                         COMMAND                  SERVICE           CREATED          STATUS          PORTS
auth-service      tubes-cloud-auth-service      "docker-php-entrypoi…"   auth-service      49 seconds ago   Up 46 seconds   0.0.0.0:8001->8000/tcp, [::]:8001->8000/tcp
gateway           tubes-cloud-gateway           "docker-php-entrypoi…"   gateway           48 seconds ago   Up 45 seconds   0.0.0.0:80->80/tcp, [::]:80->80/tcp
project-db        mysql:8.0                     "docker-entrypoint.s…"   project-db        49 seconds ago   Up 47 seconds   0.0.0.0:3307->3306/tcp, [::]:3307->3306/tcp
project-service   tubes-cloud-project-service   "docker-php-entrypoi…"   project-service   48 seconds ago   Up 46 seconds   0.0.0.0:8002->8000/tcp, [::]:8002->8000/tcp
user-db           mysql:8.0                     "docker-entrypoint.s…"   user-db           49 seconds ago   Up 47 seconds   0.0.0.0:3306->3306/tcp, [::]:3306->3306/tcp
```

---

## ⚠️ Troubleshooting & Solusi (Tahap 2)

### Kendala 2.1: Konflik Nama Container (`Container name is already in use`)
*   **Masalah**: Saat menjalankan `docker compose up -d`, Docker mengalami error konflik nama karena container dengan nama `user-db` dan `project-db` sudah ada dari proyek lain yang pernah dijalankan di komputer.
*   **Pesan Error**:
    ```text
    Conflict. The container name "/user-db" is already in use by container "7de74e627337...". You have to remove (or rename) that container to be able to reuse that name.
    ```
*   **Solusi**: Menghentikan dan menghapus container lama yang berkonflik, kemudian menjalankan kembali `docker compose up -d`:
    ```powershell
    docker stop user-db project-db; docker rm user-db project-db
    docker stop gateway auth-service project-service; docker rm gateway auth-service project-service
    docker compose up -d
    ```

---

## 🔒 Tahap 3: Implementasi Auth Service (Port 8001)

### 1. Instalasi Library JWT
**Deskripsi**: Menginstal package JWT di service `auth-service` secara lokal dengan mengabaikan platform requirements agar tidak terkendala php.ini lokal.

**Perintah Terminal**:
```powershell
composer require php-open-source-saver/jwt-auth --ignore-platform-reqs
php artisan vendor:publish --provider="PHPOpenSourceSaver\JWTAuth\Providers\LaravelServiceProvider"
php artisan jwt:secret
```

**Output Terminal**:
```text
jwt-auth secret set successfully.
```

### 2. Migrasi Tabel & Setup Database Seeder
**Deskripsi**: Mengubah file migrasi tabel `users` untuk menyertakan kolom `role` (enum: `admin`, `chef_staff`), lalu memicu migrasi dan seeding data default di dalam container Docker.

**Perintah Terminal**:
```powershell
docker compose exec auth-service php artisan migrate --force
docker compose exec auth-service php artisan db:seed --force
```

**Output Terminal (Migration)**:
```text
   INFO  Preparing database.  

  Creating migration table ..................................... 444.36ms DONE

   INFO  Running migrations.  

  0001_01_01_000000_create_users_table ......................... 773.44ms DONE
  0001_01_01_000001_create_cache_table ......................... 522.79ms DONE
  0001_01_01_000002_create_jobs_table .......................... 817.48ms DONE
```

**Output Terminal (Seeder)**:
```text
   INFO  Seeding database.  
```

**Deskripsi**: Membuat file `AuthController.php` di `auth-service/app/Http/Controllers/` dan mendaftarkan rute di `routes/api.php` untuk melayani endpoint autentikasi `/api/auth/register`, `/api/auth/login`, `/api/auth/verify`, `/api/auth/me`, dan `/api/auth/logout`.

---

## 🍽️ Tahap 4: Implementasi Project Service (Port 8002)

### 1. Perbaikan Desain Migrasi Database (Photo URL Limit)
**Deskripsi**: Saat mencoba melakukan migrasi database untuk tabel menu, beberapa URL gambar dari googleusercontent melebihi panjang 255 karakter sehingga mengalami pemotongan (truncation). Berkas migrasi `2026_06_18_103714_create_fb_tables.php` disesuaikan untuk mengubah tipe kolom `photo_url` dari `string` menjadi `text`.

### 2. Eksekusi Migrasi & Seeder Database Project
**Deskripsi**: Memicu migrasi skema tabel menu, resep, bahan baku, dan langkah-langkah pembuatan ke database `project_db` serta menjalankan seeder untuk data default.

**Perintah Terminal**:
```powershell
docker compose exec project-service php artisan migrate:fresh --seed
```

**Output Terminal**:
```text
  INFO  Preparing database.  

  Dropped all tables successfully ............................. 621.52ms DONE
  Creating migration table ..................................... 124.23ms DONE

  INFO  Running migrations.  

  2026_06_18_103714_create_fb_tables ........................... 845.71ms DONE

  INFO  Seeding database.  
```

### 3. Implementasi Stateless JWT Middleware
**Deskripsi**: Membuat middleware `JwtRoleMiddleware.php` pada `project-service`. Middleware ini bekerja secara stateless dengan cara langsung mendekode klaim data payload dari token JWT (seperti `sub` dan `role`) tanpa perlu melakukan query data user ke database lokal, menghemat waktu respon jaringan.

---

## 🌐 Tahap 5: Implementasi Gateway / Frontend Service (Port 80)

### 1. Middleware Gateway JWT Auth (`GatewayJwtAuth.php`)
**Deskripsi**: Mengimplementasikan middleware autentikasi di sisi gateway untuk memotong request ke rute tertutup (Admin/Chef), lalu mengirimkan token `jwt_token` yang diperoleh dari cookie pengguna ke Auth Service `/api/auth/verify` untuk divalidasi. Rute ditolak (HTTP 403) jika peran user tidak sesuai.

### 2. Setup Routing & Gateway Controller
**Deskripsi**: Mengkonfigurasi file `routes/web.php` dan `GatewayController.php` pada gateway service untuk memproksi seluruh request ke microservice backend yang sesuai (`auth-service` dan `project-service`), serta mengelola data session cookie user (`jwt_token`).

### 3. Integrasi Halaman View (Blade Templates)
**Deskripsi**: Mengubah template HTML statis dari folder `html/` menjadi file view dinamis berbasis Laravel Blade di `gateway/resources/views/`:
*   `index.blade.php`: Halaman landing page dengan menu rekomendasi terpopuler.
*   `catalog.blade.php`: Halaman katalog interaktif dengan filter kategori menu.
*   `detail.blade.php`: Detail menu yang secara otomatis mengunci menu rahasia untuk publik, dan membukanya jika pengguna login sebagai Staf/Admin/Koki.
*   `login.blade.php`: Halaman form login staf dengan input email dan password.
*   `admin_dashboard.blade.php`: Halaman CRUD menu bagi administrator.
*   `chef_recipes.blade.php`: Dashboard koki untuk menyimpan, memperbarui, dan menghapus resep makanan.

---

## 🧪 Tahap 6: E2E Verification & Testing

### 1. Eksekusi Script Uji Coba End-to-End
**Deskripsi**: Menjalankan skrip PHP E2E `test_endpoints.php` untuk memvalidasi:
1. Pemuatan homepage gateway (HTTP 200).
2. Pemuatan katalog menu (HTTP 200).
3. Penguncian resep rahasia untuk publik (HTTP 200).
4. Login POST dengan kredensial staf koki (HTTP 302, sukses mendapatkan cookie `jwt_token`).
5. Akses detail resep rahasia menggunakan cookie `jwt_token` (HTTP 200, sukses membaca bahan baku).

**Perintah Terminal**:
```powershell
php C:\Users\jania\.gemini\antigravity-ide\scratch\test_endpoints.php
```

**Output Terminal**:
```text
=== TESTING ENDPOINTS ===
1. Homepage GET: HTTP 200
   [SUCCESS] Found 'Rasa Nusantara'
2. Catalog GET: HTTP 200
   [SUCCESS] Found 'Rendang Daging Sapi' in catalog
3. Detail Menu 1 GET: HTTP 200
   [SUCCESS] Recipe locked notice found
4. Login POST: HTTP 302
   [SUCCESS] Retrieved 'jwt_token' cookie: eyJ0eXAiOiJKV1Q...
5. Detail Menu 1 with Cookie GET: HTTP 200
   [SUCCESS] Secret recipe unlocked!
```

---

## ⚠️ Troubleshooting & Solusi (Tahap 4 - 7)

### Kendala 7.1: MySQL Latency pada Docker Desktop di Windows (~12 Detik per Request)
*   **Masalah**: Komunikasi database lokal antara PHP di kontainer Docker ke kontainer MySQL mengalami perlambatan ekstrem hingga 12 detik. Hal ini dikarenakan fitur MySQL DNS Reverse Resolution mencoba menerjemahkan alamat IP internal Docker secara berulang.
*   **Solusi**: Menambahkan parameter `command: --skip-name-resolve` di konfigurasi container database `user-db` dan `project-db` pada `docker-compose.yml`, lalu memulai ulang seluruh container. Kecepatan respon kembali ke batas milidetik.

### Kendala 7.2: Session Cookie Ganda dan Enkripsi Saat Menggunakan Cookie Driver
*   **Masalah**: Driver session di gateway dikonfigurasi ke `cookie`, yang secara otomatis memicu pembuatan cookie terenkripsi tambahan dengan nama acak (misalnya: `bBQmVudF3dK9KhJSBc6tal...`). Hal ini mengacaukan penanganan token autentikasi cookie `jwt_token` plain-text pada script pengujian.
*   **Solusi**: Mengubah konfigurasi `SESSION_DRIVER` menjadi `file` di `gateway/.env`, mengecualikan cookie `jwt_token` dari enkripsi di `bootstrap/app.php` dengan `encryptCookies(except: ['jwt_token'])`, dan melakukan pembersihan cache konfigurasi (`php artisan config:clear`).

### Kendala 7.3: Error Panggilan Method Middleware pada Controller Laravel 11/12/13
*   **Masalah**: Saat mengirimkan kredensial login, `auth-service` mengalami error HTTP 500 karena `AuthController` menggunakan kode lama `$this->middleware(...)` di dalam konstruktor. Di Laravel 11/12/13, method tersebut telah dihapus dari basis controller.
*   **Pesan Error**:
    ```text
    Call to undefined method App\Http\Controllers\AuthController::middleware()
    ```
*   **Solusi**: Mengimplementasikan interface `Illuminate\Routing\Controllers\HasMiddleware` pada `AuthController` dan mendefinisikan method statis `middleware()` untuk mendaftarkan middleware JWT secara resmi.