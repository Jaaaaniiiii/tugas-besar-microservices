# Product Requirement Document (PRD) - CulinaryCraft Hub

## 1. Overview
Aplikasi ini adalah Sistem Katalog Menu Restoran dan Manajemen Resep Internal Koki untuk UAS Cloud Computing.

## 2. Fitur Utama (Tema 5 - F&B)
- **Katalog Menu & Galeri**: Pelanggan bisa melihat daftar menu makanan beserta foto (diambil dari halaman catalog.html).
- **Harga Dinamis**: Harga menu restoran bisa berubah otomatis berdasarkan logika sistem (diskon jam tertentu).
- **Resep Internal Rahasia**: Halaman khusus koki untuk mengelola bahan baku, takaran, dan cara masak (diambil dari halaman recipe-management.html).

## 3. Keamanan & Akses
- Pelanggan hanya bisa melihat katalog (Public).
- Koki/Staff harus login untuk melihat resep rahasia dan inventaris dapur (Restricted).

Detailed Tugas TUBES CLOUD:
TB
TugasBesar.io
Overview
Arsitektur
Deploy Ubuntu
Pengumpulan
Penilaian
10 Tema
Deploy Guide
Laravel Microservices & Ubuntu Server Deployment 2026
Bangun Aplikasi
Microservices dengan Laravel
Tugas besar arsitektur microservices lengkap dengan JWT Auth, Docker Containerization, Role-Based Access Control, dan Deployment ke Ubuntu Server.

Panduan Deploy Ubuntu
Format Pengumpulan
3
Service Terpisah
2
Database Terpisah
10
Tema Pilihan
100
Total Poin
Ringkasan Tugas
Apa yang Harus Dibangun?
Tugas besar ini mensimulasikan pengembangan aplikasi enterprise-grade dengan arsitektur modern.

3 Service Terpisah
Auth Service, Main/Project Service, dan Gateway/Frontend Service berjalan dalam container Docker terpisah yang saling berkomunikasi via Docker network.

Auth Service
Project Service
Gateway
2 Database Terpisah
User Database untuk akun & role, dan Project Database untuk data bisnis. Kredensial tidak boleh hard-coded, gunakan environment variables.

User DB
Project DB
Env Variables
Deploy ke Ubuntu Server
Deployment final ke Ubuntu Server (VM/VPS) menggunakan Docker Compose. Wajib menyertakan laporan dan video demo sebagai bukti.

Ubuntu 22.04/24.04
Docker
VPS/VM
Arsitektur Sistem
Diagram Arsitektur Microservices
Setiap service berjalan dalam container terpisah dengan tanggung jawab yang jelas.

Client Browser
HTTP Request
Gateway / Frontend
Laravel Blade + Tailwind

API Routing, Load Balancing, UI

Port 80
Auth Service
Laravel + JWT

Login, Register, Token JWT, Role

Port 8001
User Database

PostgreSQL / MySQL

Project Service
Laravel API

CRUD Data Bisnis, Validasi

Port 8002
Project Database

MySQL / PostgreSQL / MongoDB

Semua service terhubung melalui Docker Network
Alur Autentikasi JWT
1
User login/register via Gateway, Gateway forward ke Auth Service

2
Auth Service validasi & generate JWT token

3
Token dikembalikan ke client, disimpan di cookie HttpOnly

4
Setiap request ke Project Service membawa JWT untuk validasi role

Role-Based Access Control
Admin

Full CRUD pada SEMUA data (Create, Read, Update, Delete)

User

Read & Update hanya pada data milik sendiri

Ubuntu Server Deployment
Panduan Deploy ke Ubuntu Server
Langkah-langkah lengkap deployment microservices ke Ubuntu Server menggunakan Docker Compose.

Prasyarat Server
OS
Ubuntu Server 22.04 LTS atau 24.04 LTS

Spesifikasi Minimum
2 vCPU, 4GB RAM, 20GB Storage

Akses
SSH Key atau Password, Port 22 terbuka

Install Docker & Docker Compose
Update sistem dan install Docker beserta Docker Compose plugin.

# Update package index
sudo apt update && sudo apt upgrade -y

# Install dependencies
sudo apt install -y apt-transport-https ca-certificates curl gnupg lsb-release

# Add Docker GPG key
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /usr/share/keyrings/docker-archive-keyring.gpg

# Add Docker repository
echo "deb [arch=$(dpkg --print-architecture) signed-by=/usr/share/keyrings/docker-archive-keyring.gpg] https://download.docker.com/linux/ubuntu $(lsb_release -cs) stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null

# Install Docker Engine
sudo apt update && sudo apt install -y docker-ce docker-ce-cli containerd.io docker-compose-plugin

# Add user to docker group (logout & login ulang)
sudo usermod -aG docker $USER

# Verify installation
docker --version && docker compose version
Clone Repository ke Server
Clone repository project dari GitHub/GitLab ke direktori server.

# Buat direktori project
mkdir -p ~/microservices && cd ~/microservices

# Clone repository (ganti dengan URL repo kalian)
git clone https://github.com/username/tugas-besar-microservices.git .

# Atau upload via SCP dari local
# scp -r ./project user@server_ip:/home/user/microservices/
Konfigurasi Environment Variables
Buat file .env untuk setiap service. JANGAN hard-code credential!

# Auth Service .env
cd auth-service && cp .env.example .env
nano .env

# Isi konfigurasi berikut:
APP_NAME="AuthService"
APP_ENV=production
APP_KEY=base64:...
APP_DEBUG=false

DB_CONNECTION=mysql
DB_HOST=user-db
DB_PORT=3306
DB_DATABASE=user_db
DB_USERNAME=db_user
DB_PASSWORD=strong_password_here

JWT_SECRET=your_jwt_secret_key
JWT_TTL=60
Penting!

Gunakan password yang kuat dan unik. Jangan pernah commit file .env ke repository. Tambahkan .env ke .gitignore.

Docker Compose Configuration
Pastikan docker-compose.yml sudah terkonfigurasi dengan benar untuk production.

version: '3.8'

services:
  # Gateway / Frontend
  gateway:
    build: ./gateway
    container_name: gateway
    ports:
      - "80:80"
    depends_on:
      - auth-service
      - project-service
    networks:
      - microservices-network

  # Auth Service
  auth-service:
    build: ./auth-service
    container_name: auth-service
    ports:
      - "8001:8000"
    environment:
      - APP_ENV=production
    env_file:
      - ./auth-service/.env
    depends_on:
      - user-db
    networks:
      - microservices-network

  # Project Service
  project-service:
    build: ./project-service
    container_name: project-service
    ports:
      - "8002:8000"
    environment:
      - APP_ENV=production
    env_file:
      - ./project-service/.env
    depends_on:
      - project-db
    networks:
      - microservices-network

  # User Database
  user-db:
    image: mysql:8.0
    container_name: user-db
    environment:
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_DATABASE: user_db
    volumes:
      - user-db-data:/var/lib/mysql
    networks:
      - microservices-network

  # Project Database
  project-db:
    image: mysql:8.0
    container_name: project-db
    environment:
      MYSQL_ROOT_PASSWORD: root_password
      MYSQL_DATABASE: project_db
    volumes:
      - project-db-data:/var/lib/mysql
    networks:
      - microservices-network

volumes:
  user-db-data:
  project-db-data:

networks:
  microservices-network:
    driver: bridge
Build & Run Containers
Build image dan jalankan semua service dalam mode detached.

# Build dan jalankan semua service
docker compose up -d --build

# Cek status container
docker compose ps

# Cek logs jika ada error
docker compose logs -f [service_name]

# Jalankan migration (jika belum)
docker compose exec auth-service php artisan migrate --force
docker compose exec project-service php artisan migrate --force

# Generate JWT secret
docker compose exec auth-service php artisan jwt:secret

# Seed data awal (opsional)
docker compose exec auth-service php artisan db:seed
Konfigurasi Firewall & Reverse Proxy
Aktifkan UFW dan konfigurasi Nginx sebagai reverse proxy untuk production.

# Install UFW (Uncomplicated Firewall)
sudo apt install -y ufw

# Allow SSH, HTTP, HTTPS
sudo ufw allow 22/tcp
sudo ufw allow 80/tcp
sudo ufw allow 443/tcp

# Enable firewall
sudo ufw enable

# Install Nginx sebagai reverse proxy
sudo apt install -y nginx

# Konfigurasi Nginx (sederhana)
sudo nano /etc/nginx/sites-available/microservices
Contoh Konfigurasi Nginx:

server {
    listen 80;
    server_name your-domain.com;

    location / {
        proxy_pass http://localhost:80;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
    }
}
Verifikasi Deployment
Pastikan semua service berjalan dengan benar dan bisa diakses.

# Cek container yang berjalan
docker compose ps

# Test endpoint dari server
curl http://localhost:80
curl http://localhost:8001/api/health
curl http://localhost:8002/api/health

# Cek IP publik server
curl ifconfig.me

# Test dari browser/external
# http://your-server-ip/
# http://your-server-ip:8001/api/...
Gateway

Port 80

Auth Service

Port 8001

Project Service

Port 8002

Troubleshooting Umum
Permission Denied saat docker command

Solusi: sudo usermod -aG docker $USER lalu logout & login ulang.

Port sudah digunakan

Solusi: sudo lsof -i :80 lalu kill process atau ganti port di docker-compose.yml.

Database connection refused

Solusi: Pastikan DB_HOST di .env menggunakan nama service container (bukan localhost).

JWT token invalid

Solusi: Pastikan JWT_SECRET sama di semua service yang membutuhkan validasi token.

Format Pengumpulan
Yang Wajib Dikumpulkan
Tiga komponen utama yang harus disiapkan dan dikumpulkan sebagai bukti pengerjaan tugas besar.

1. Laporan Tugas
Dokumen PDF yang berisi penjelasan lengkap arsitektur, implementasi, dan hasil deployment.

Cover, Daftar Isi, dan Identitas Kelompok
Penjelasan Arsitektur Microservices
Diagram Arsitektur (gambar/draw.io)
Penjelasan Setiap Service
Screenshot Hasil Deploy di Ubuntu
Daftar Endpoint API (method & response)
Konfigurasi Docker & Docker Compose
Langkah-langkah Deployment
Kesimpulan & Saran Pengembangan
Format File:

PDF, maksimal 50 halaman, font Times New Roman / Arial 12, spasi 1.5

2. Video Demo
Rekaman layar yang menunjukkan aplikasi berjalan dan fitur-fitur utama yang diimplementasikan.

Durasi 10-15 menit
Perkenalan Tim & Pembagian Tugas
Demo Login & Register (JWT)
Demo CRUD Data (Admin vs User)
Demo Role-Based Access Control
Tunjukkan Aplikasi Berjalan di Ubuntu
Tunjukkan Docker Container Aktif
Penjelasan Singkat Arsitektur
Kesimpulan & Refleksi
Format & Upload:

MP4, 1080p, upload ke YouTube (Unlisted) atau Google Drive. Sertakan link di laporan.

3. Source Code
Repository lengkap dengan struktur folder yang rapi dan dokumentasi build.

Repository GitHub/GitLab (Public/Private)
README.md Lengkap
Dockerfile untuk Setiap Service
docker-compose.yml
.env.example (tanpa credential asli)
Migration & Seeder
Postman Collection / API Docs
.gitignore sudah benar
Commit history yang jelas
Struktur Folder:

tugas-besar-microservices/
├── README.md
├── docker-compose.yml
├── gateway/
│   ├── Dockerfile
│   └── ...
├── auth-service/
│   ├── Dockerfile
│   ├── .env.example
│   └── ...
└── project-service/
    ├── Dockerfile
    ├── .env.example
    └── ...
Timeline Pengumpulan
Minggu 1-2
Perencanaan & Setup Environment

Pemilihan tema, desain database, setup Docker lokal

Implementasi Auth Service & Gateway

Minggu 3-5
Pengembangan Service

Minggu 6-7
Deployment & Testing

Deploy ke Ubuntu Server, testing end-to-end, dokumentasi

Kumpulkan laporan, video demo, dan link repository

Minggu 8
Pengumpulan & Presentasi

Rubric Penilaian
Aspek & Bobot Penilaian
Total 100 poin yang harus dipenuhi untuk mendapatkan nilai maksimal.

25%
Fungsionalitas & Arsitektur
Aplikasi berfungsi lengkap (CRUD, login, role) dengan arsitektur microservices yang benar.

15%
Deployment ke Ubuntu
Semua service berjalan di Ubuntu Server, Docker container aktif, konfigurasi environment & secrets aman.

10%
Security & Authorization
Implementasi JWT, role-based access, validasi input, dan proteksi endpoint sudah tepat.

10%
Error Handling & Logging
Penanganan error konsisten, kode HTTP sesuai, pesan error informatif, logging tersedia.

10%
UI/UX
Tampilan menarik, navigasi jelas, validasi input, pesan responsif.

10%
Kualitas Kode & Struktur
Struktur rapi, modular, komentar jelas, repo tertata, dokumentasi build lengkap.

10%
Dokumentasi & Laporan
README, diagram arsitektur, penjelasan endpoint, dan langkah deploy lengkap.

10%
Presentasi & Demo
Demo berjalan lancar, penjelasan teknis jelas, mampu menjawab pertanyaan dengan baik.

Pilihan Tema 2026
10 Tema Baru untuk Laravel
Tema-tema fresh yang relevan dengan tren industri saat ini, dirancang khusus untuk arsitektur microservices Laravel.

Community
1. Sistem Manajemen Event Komunitas Tech
Platform terpusat untuk meetup, workshop, dan hackathon. Fitur pendaftaran, check-in QR code, sertifikat otomatis, dan rekap kehadiran.

QR Check-in
Sertifikat Otomatis
Rekap Kehadiran
Sustainability
2. Sistem Tracking Carbon Footprint Personal
Aplikasi tracking jejak karbon harian. User input aktivitas, sistem hitung estimasi emisi CO2. Leaderboard, tips hemat karbon, laporan bulanan.

Kalkulasi Emisi
Leaderboard
Laporan Bulanan
Hospitality
3. Sistem Co-Working Space Booking
Platform booking ruang kerja dengan peta lantai interaktif, slot waktu, integrasi fasilitas (proyektor, whiteboard), dan riwayat booking.

Peta Lantai
Slot Booking
Fasilitas
Productivity
4. Sistem Manajemen Freelance Project
Dashboard manajemen proyek freelance: tracking proyek per klien, milestone & deadline, status pembayaran, dan invoice generator.

Milestone
Invoice
Deadline
F&B
5. Sistem Katalog Menu & Resep Restoran
Katalog menu digital dengan kategori, harga dinamis, galeri foto, dan manajemen resep internal (bahan, takaran, cara masak).

Resep Internal
Harga Dinamis
Galeri
Gaming
6. Sistem Manajemen Komunitas Gaming
Platform manajemen tim esports: roster pemain, jadwal pertandingan, statistik win/loss/KDA, dan inventaris perangkat gaming.

Statistik KDA
Roster
Inventaris
E-Commerce
7. Sistem Subscription Box Management
Manajemen subscription box bulanan: katalog box, pelanggan subscription, isi box per periode, dan tracking status pengiriman.

Periode Box
Tracking
Subscription
Media
8. Sistem Manajemen Konten Kreator
CMS khusus content creator: pipeline konten (ide ke scripting ke filming ke editing ke uploaded), jadwal multi-platform, tracking performa.

Pipeline
Multi-Platform
Analytics
Creative
9. Sistem Manajemen Aset Digital (DAM)
Digital Asset Management: upload file, tagging, kategori, versioning, preview thumbnail, dan generate link sharing ke klien.

Versioning
Share Link
Tagging
Nonprofit
10. Sistem Manajemen Volunteer & Relawan
Platform manajemen relawan: registrasi dengan skill, matching kegiatan berdasarkan skill & lokasi, absensi, dan rekap jam relawan.

Skill Matching
Rekap Jam
Sertifikat
Rekomendasi Teknologi
Tech Stack untuk Laravel Microservices
Pilihan teknologi yang direkomendasikan untuk setiap layer aplikasi.

Backend Framework
Core Framework

Laravel 11 / 12 
PHP 8.3+
Authentication
JWT & Session

tymon/jwt-auth 
Laravel Sanctum
Database
User & Project DB

PostgreSQL 
MySQL
Containerization
Docker & Compose

Docker 
Docker Compose
Deployment Server
Ubuntu Server

Ubuntu 22.04/24.04 
VPS / VM
Frontend & UI
Gateway Layer

Laravel Blade 
Tailwind CSS
TB
TugasBesar.io
Tugas Besar Arsitektur Microservices dengan Laravel & Ubuntu Server

Laravel 11/12
|
Docker
|
Ubuntu
|
JWT

