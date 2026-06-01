## Sistem Reservasi Pendakian Gunung dengan PHP dan MySQL (Gunung Ciremai)

## Latar Belakang

- Proses reservasi pendakian manual, pendaki harus datang langsung untuk mendaftar
- Resiko terjadinya kelebihan kuota pendaki dalam satu hari untuk setiap jalur pendakian
- Admin kesulitan dalam melihat laporan reservasi

## Tujuan

- Mempermudah pendaki dalam melakukan reservasi secara online
- Menghindari kelebihan kuota dengan sistem pembatasan otomatis berdasarkan kapasitas
- Menyediakan laporan secara otomatis

## Teknologi yang digunakan

- PHP Native versi 7.\* (backend)
- HTML, CSS, Javascript (frontend)
- MySQL (database)
- Apache (Web Server)
- Visual Studio Code (Text Editor)

## Fitur pengguna

### 1. Admin

| No  | Fitur                      | Keterangan                             |
| --- | -------------------------- | -------------------------------------- |
| 1.  | Login                      | -                                      |
| 2.  | Dashboard                  | Ucapan selamat datang                  |
| 3.  | Manajemen Akun             | lihat, tambah, ubah, hapus             |
| 4.  | Manajemen Jalur Pendakian  | lihat, tambah, ubah, hapus             |
| 5.  | Manajemen Jadwal Pendakian | lihat, tambah, ubah, hapus             |
| 6.  | Manajemen Reservasi        | lihat, detail, verifikasi, batal, cari |
| 7.  | Laporan Reservasi          | lihat, cari                            |
| 8.  | Logout                     | -                                      |

### 2. Pendaki

| No  | Fitur                       | Keterangan                                                            |
| --- | --------------------------- | --------------------------------------------------------------------- |
| 1.  | Halaman Utama               | banner, tombol reservasi, list jalur pendakian                        |
| 2.  | Jalur Pendakian             | lihat, detail                                                         |
| 3.  | Jadwal Pendakian            | lihat                                                                 |
| 4.  | Registrasi                  | -                                                                     |
| 5.  | Login                       | -                                                                     |
| 6.  | Reservasi Pendakian         | biodata pendaki, checkout, upload bukti bayar                         |
| 7.  | Riwayat Reservasi Pendakian | lihat, cari, detail, batal, upload bukti bayar, cetak bukti reservasi |
| 8.  | Logout                      | -                                                                     |

## Struktur Database : mountain_reservation

### 1. Tabel : users

| No  | Kolom      | Tipe Data               |
| --- | ---------- | ----------------------- |
| 1.  | id         | int, PK, AI             |
| 2.  | name       | varchar(50)             |
| 3.  | email      | varchar(50)             |
| 4.  | password   | varchar(255)            |
| 5.  | role       | enum('admin','pendaki') |
| 6.  | created_at | datetime                |

### 2. Tabel : hiking_trails

| No  | Kolom       | Tipe Data    |
| --- | ----------- | ------------ |
| 1.  | id          | int, PK, AI  |
| 2.  | name        | varchar(100) |
| 3.  | description | text         |
| 4.  | photo       | varchar(255) |
| 5.  | created_at  | datetime     |

### 3. Tabel : schedules

| No  | Kolom           | Tipe Data   |
| --- | --------------- | ----------- |
| 1.  | id              | int, PK, AI |
| 2.  | hiking_trail_id | int, FK     |
| 3.  | start_date      | date        |
| 4.  | end_date        | date        |
| 5.  | ticket_price    | int         |
| 6.  | quota           | int         |
| 7.  | created_at      | datetime    |

## 4. Tabel : reservations

| No  | Kolom          | Tipe Data                                                                                                      |
| --- | -------------- | -------------------------------------------------------------------------------------------------------------- |
| 1.  | id             | int, PK, AI                                                                                                    |
| 2.  | user_id        | int, FK                                                                                                        |
| 3.  | schedule_id    | int, FK                                                                                                        |
| 4.  | code           | varchar(18)                                                                                                    |
| 5.  | status         | enum('pending payment','pending verification', 'verified', 'checked in', 'completed', 'cancelled', 'rejected') |
| 6.  | total_amount   | int                                                                                                            |
| 7.  | payment_method | varchar(50)                                                                                                    |
| 8.  | notes          | varchar(255)                                                                                                   |
| 9.  | payment_image  | varchar(255)                                                                                                   |
| 10. | payment_date   | date                                                                                                           |
| 11. | created_at     | datetime                                                                                                       |

### 5. Tabel : reservation_details

| No  | Kolom          | Tipe Data               |
| --- | -------------- | ----------------------- |
| 1.  | id             | int, PK, AI             |
| 2.  | reservation_id | int, FK                 |
| 3.  | nik            | varchar(16)             |
| 4.  | name           | varchar(50)             |
| 5.  | phone          | varchar(30)             |
| 6.  | status         | enum('ketua','anggota') |

## Estimasi Pengerjaan Projek

| No  | Nama Tugas                                                            | Estimasi Waktu |
| --- | --------------------------------------------------------------------- | -------------- |
| 1.  | Analisis & Rancangan Sistem                                           | 1 hari         |
| 2.  | Persiapan Awal & Desain Database                                      | 1 hari         |
| 3.  | Halaman Utama Pendaki                                                 | 1 hari         |
| 4.  | Registrasi Pendaki                                                    | 1 hari         |
| 5.  | Login Pendaki                                                         | 1 hari         |
| 6.  | Jalur Pendakian (lihat, detail)                                       | 2 hari         |
| 7.  | Jadwal Pendakian (lihat)                                              | 1 hari         |
| 8.  | Reservasi Pendakian (biodata pendaki, checkout, upload bukti bayar)   | 3 hari         |
| 9.  | Riwayat Reservasi (lihat, cari, detail, batal, cetak bukti reservasi) | 3 hari         |
| 10. | Login Admin                                                           | 1 hari         |
| 11. | Dashboard                                                             | 1 hari         |
| 12. | Manajemen Akun (lihat, tambah, ubah, hapus)                           | 2 hari         |
| 13. | Manajemen Jalur Pendakian (lihat, tambah, ubah, hapus)                | 2 hari         |
| 14. | Manajemen Jadwal Pendakian (lihat, tambah, ubah, hapus)               | 2 hari         |
| 15. | Manajemen Reservasi (lihat, detail, batal, cari, verifikasi)          | 3 hari         |
| 16. | Laporan Reservasi (lihat, cari)                                       | 1 hari         |
"# reservasi-pendakian" 
