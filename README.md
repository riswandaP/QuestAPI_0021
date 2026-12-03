# QuestAPI_0021

Aplikasi Android **MyDataSiswa** (Kotlin + Jetpack Compose) yang mengonsumsi REST API PHP + MySQL
menggunakan **Retrofit**. Aplikasi dapat **menampilkan daftar siswa (GET)** dan **menambah siswa (POST)**.

## Ringkasan Fitur

- Menampilkan daftar siswa dari server (GET) dengan status Loading / Success / Error.
- Menambah siswa baru (POST) dengan validasi input.

## Teknologi

| Bagian | Teknologi |
|---|---|
| UI | Jetpack Compose, Material 3, Navigation Compose |
| Arsitektur | MVVM + Repository + dependency container (`ContainerApp`) |
| Jaringan | Retrofit, OkHttp (logging interceptor), kotlinx-serialization |
| Backend | PHP (mysqli) + MySQL via XAMPP |

## Struktur Proyek

```
app/src/main/java/com/example/mydatasiswa/
├── apiservice/    ServiceApiSiswa.kt        # definisi endpoint Retrofit
├── modeldata/     DataSiswa.kt              # model data (@Serializable)
├── repositori/    RepositoryDataSiswa.kt, ContainerApp.kt
├── viewmodel/     HomeViewModel, EntryViewModel, PenyediaViewModel
├── view/          HalamanHome, HalamanEntry, SiswaTopAppBar
├── uicontroller/  PetaNavigasi.kt, route/Destinasi*.kt
└── MainActivity.kt
backend/
├── umyTI/         koneks.php, bacaTeman.php, insertTM.php
└── database.sql   # skema database TIUMY, tabel teman
screenshots/       # bukti operasi (dipakai di README ini)
```

## Endpoint API

| Operasi | Method | Endpoint | Body (JSON) |
|---|---|---|---|
| Baca semua data | GET | `http://10.0.2.2/umyTI/bacaTeman.php` | – |
| Tambah data | POST | `http://10.0.2.2/umyTI/insertTM.php` | `{"id":0,"nama":"..","alamat":"..","telpon":".."}` |

> `10.0.2.2` adalah alamat `localhost` komputer jika diakses dari emulator Android.

## Cara Menjalankan

1. Jalankan **Apache** dan **MySQL** di XAMPP.
2. Salin folder `backend/umyTI` ke `C:\xampp\htdocs\umyTI`.
3. Buka phpMyAdmin, jalankan isi `backend/database.sql`.
4. Tes di browser: `http://localhost/umyTI/bacaTeman.php` (harus menampilkan JSON `[]` atau daftar data).
5. Buka proyek di Android Studio, jalankan di emulator.
6. Jika memakai HP fisik, ganti `baseurl` di `ContainerApp.kt` dengan IP laptop (mis. `http://192.168.x.x/umyTI/`).

---

## Dokumentasi Operasi (Screenshot)

### 1. Persiapan database
Tabel `teman` pada database `TIUMY` di phpMyAdmin.

![Database](screenshots/01-database.png)

### 2. Tes endpoint GET di browser/Postman
`GET /umyTI/bacaTeman.php` mengembalikan data dalam format JSON.

![GET API](screenshots/02-get-api-browser.png)

### 3. READ — Halaman Home (daftar siswa)
Aplikasi memanggil GET saat dibuka dan menampilkan data dalam `LazyColumn`.

![Home](screenshots/03-home-list.png)

### 4. Tampilan Loading
`StatusUiSiswa.Loading` ditampilkan saat data sedang diambil.

![Loading](screenshots/04-loading.png)

### 5. Tampilan Error + tombol Retry
Muncul bila server mati / tidak terjangkau (`StatusUiSiswa.Error`).

![Error](screenshots/05-error-retry.png)

### 6. CREATE — Form tambah siswa (kosong)
Tombol **Submit** nonaktif selama ada field yang kosong (validasi di `EntryViewModel`).

![Form kosong](screenshots/06-entry-kosong.png)

### 7. CREATE — Form tambah siswa (terisi)
Setelah semua field terisi, tombol **Submit** aktif.

![Form terisi](screenshots/07-entry-terisi.png)

### 8. CREATE — Hasil POST
Setelah Submit, data tampil di halaman Home.

![Setelah tambah](screenshots/08-home-setelah-tambah.png)

### 9. Bukti data masuk ke database
![Database setelah insert](screenshots/09-database-setelah-insert.png)

### 10. Log request/response di Logcat
`HttpLoggingInterceptor` menampilkan request `POST insertTM.php` dan `GET bacaTeman.php`.

![Logcat](screenshots/10-logcat.png)

---

## Catatan Perubahan pada Backend

`insertTM.php` pada soal diperbaiki: memakai *prepared statement* (mencegah SQL injection),
mengembalikan status HTTP 400/500 yang sesuai, dan menghapus variabel `$response` yang tidak terdefinisi.
