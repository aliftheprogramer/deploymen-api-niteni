# Poktani - API Backend

![Logo Poktani](https://placehold.co/600x300/2D6A4F/FFFFFF?text=Poktani)

Selamat datang di repository backend untuk aplikasi Poktani. Proyek ini menyediakan RESTful API yang kuat dan terstruktur untuk mengelola data pertanian, mulai dari manajemen lahan, persemaian, siklus tanam, hingga pencatatan panen dan penggunaan nutrisi.

Aplikasi ini dibangun dengan arsitektur **Controller-Service-Repository** untuk memastikan kode yang bersih, terorganisir, dan mudah dikelola.

---

## Daftar Isi
1.  [Fitur Utama](#fitur-utama)
2.  [Teknologi yang Digunakan](#teknologi-yang-digunakan)
3.  [Prasyarat](#prasyarat)
4.  [Instalasi & Setup](#instalasi--setup)
    -   [Lingkungan Development](#a-lingkungan-development)
    -   [Lingkungan Production](#b-lingkungan-production)
5.  [Dokumentasi API](#dokumentasi-api)
6.  [Menjalankan Tes](#menjalankan-tes)
7.  [Deployment (CI/CD)](#deployment-cicd)

---

## Fitur Utama

-   **Manajemen Pengguna & Otentikasi**: Registrasi multi-peran (`farmer`, `admin`, `partner`), login dengan email atau nomor telepon, dan autentikasi berbasis token menggunakan Laravel Sanctum.
-   **Manajemen Data Master**: CRUD penuh untuk data referensi seperti Benih (`Seeds`), Nutrisi (`Nutrients`), Satuan (`Units`), dan Jenis Tanah (`Soil Types`).
-   **Manajemen Lahan (Fields)**: CRUD untuk lahan pertanian, lengkap dengan detail alamat, luas, dan jenis tanah.
-   **Siklus Pertanian Lengkap**:
    -   **Persemaian (Nurseries)**: Lacak aktivitas persemaian dari benih hingga menjadi bibit.
    -   **Penanaman (Crops)**: Catat aktivitas tanam di lahan, baik dari persemaian maupun tanam langsung.
    -   **Panen (Harvests)**: Catat hasil panen berkali-kali untuk setiap siklus tanam, lengkap dengan data *snapshot* untuk menjaga integritas historis.
    -   **Penggunaan Nutrisi**: Catat penggunaan pupuk dan pestisida pada setiap tanaman.
-   **API yang Fleksibel**: Endpoint daftar mendukung paginasi berbasis kursor, pencarian, dan pengurutan.
-   **Otorisasi Berbasis Peran**: Hak akses untuk setiap aksi dibatasi menggunakan Laravel Policy, memastikan pengguna hanya dapat mengakses data miliknya.

## Teknologi yang Digunakan

-   **Backend**: Laravel 10
-   **Database**: PostgreSQL 15
-   **Kontainerisasi**: Docker & Docker Compose
-   **Web Server**: Nginx
-   **CI/CD**: GitHub Actions

## Prasyarat

Sebelum memulai, pastikan Anda telah menginstal perangkat lunak berikut di mesin Anda:
-   [Docker](https://www.docker.com/get-started)
-   [Docker Compose](https://docs.docker.com/compose/install/)
-   [Git](https://git-scm.com/)

## Instalasi & Setup

Proyek ini menggunakan Docker untuk kedua lingkungan, memastikan konsistensi dan kemudahan setup.

### A. Lingkungan Development

Setup ini dioptimalkan untuk pengembangan lokal dengan fitur *live-reloading*.

1.  **Clone Repository**
    ```bash
    git clone [https://github.com/your-username/poktani-be.git](https://github.com/your-username/poktani-be.git)
    cd poktani-be
    ```

2.  **Buat File `.env`**
    Salin file `.env.example` menjadi `.env`.
    ```bash
    cp .env.example .env
    ```
    Pastikan konfigurasi database di `.env` sesuai dengan `docker-compose.yml` untuk development (biasanya `DB_HOST=db`, `DB_PORT=5432`).

3.  **Atur Variabel UID/GID (Hanya untuk Linux/macOS)**
    Untuk menghindari masalah izin file, ekspor ID pengguna dan grup Anda.
    ```bash
    export UID=$(id -u) && export GID=$(id -g)
    ```

4.  **Jalankan Docker Compose**
    Bangun image dan jalankan semua layanan.
    ```bash
    docker compose up -d --build
    ```

5.  **Instal Dependensi & Jalankan Migrasi**
    Masuk ke dalam kontainer `app` untuk menjalankan perintah Artisan.
    ```bash
    docker compose exec app composer install
    docker compose exec app php artisan key:generate
    docker compose exec app php artisan migrate:fresh --seed
    ```

6.  **Selesai!** Aplikasi Anda sekarang berjalan di `http://localhost:8000`.

### B. Lingkungan Production

Setup ini menggunakan image Docker yang teroptimalkan dan konfigurasi yang aman.

1.  **Buat File `.env.prod`**
    Di server produksi Anda, buat file `.env.prod` dengan konfigurasi yang sesuai (misalnya, `APP_ENV=production`, `APP_DEBUG=false`, dan kredensial database produksi).

2.  **Jalankan Docker Compose**
    Gunakan file `docker-compose.prod.yml` untuk menjalankan aplikasi.
    ```bash
    docker compose -f docker-compose.prod.yml up -d --build
    ```

3.  **Jalankan Migrasi & Optimasi (jika tidak menggunakan CI/CD)**
    ```bash
    docker compose -f docker-compose.prod.yml exec app php artisan migrate --force
    docker compose -f docker-compose.prod.yml exec app php artisan config:cache
    docker compose -f docker-compose.prod.yml exec app php artisan route:cache
    ```

## Dokumentasi API

Dokumentasi lengkap untuk semua endpoint, termasuk contoh request dan response, tersedia dalam format Postman Collection atau file Markdown di dalam repository ini. Silakan merujuk ke file `POKTANI_API_DOCUMENTATION.md`.

## Menjalankan Tes

Untuk menjalankan suite tes otomatis (PHPUnit), gunakan perintah berikut di lingkungan development:
```bash
docker compose exec app php artisan test
