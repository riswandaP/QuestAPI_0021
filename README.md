# QuestAPI_0021

Aplikasi Android **MyDataSiswa** (Kotlin + Jetpack Compose) yang mengonsumsi REST API PHP + MySQL
menggunakan **Retrofit**. Aplikasi mendukung operasi CRUD lengkap: **menampilkan daftar (GET)**, **menambah (POST)**,
**melihat detail (GET by id)**, **mengubah (PUT)**, dan **menghapus (DELETE)** data siswa.

## Ringkasan Fitur

- Menampilkan daftar siswa dari server (GET) dengan status Loading / Success / Error.
- Menambah siswa baru (POST) dengan validasi input.
- Melihat detail siswa dengan mengetuk item pada daftar (GET by id).
- Mengubah data siswa lewat form edit yang terisi data lama (PUT).
- Menghapus siswa dengan dialog konfirmasi (DELETE).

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
├── viewmodel/     HomeViewModel, EntryViewModel, DetailViewModel, EditViewModel
│   └── provider/  PenyediaViewModel.kt        # ViewModel factory
├── view/          HalamanHome, HalamanEntry, HalamanDetail, HalamanEdit, SiswaTopAppBar
├── uicontroller/  PetaNavigasi.kt, route/Destinasi*.kt
└── MainActivity.kt
backend/
├── umyTI/         koneks.php, bacaTeman.php, baca1Teman.php, insertTM.php, editTM.php, deleteTM.php
└── database.sql   # skema database TIUMY, tabel teman
screenshots/       # bukti operasi (dipakai di README ini)
```

## Endpoint API

| Operasi | Method | Endpoint | Body (JSON) |
|---|---|---|---|
| Baca semua data | GET | `http://10.0.2.2/umyTI/bacaTeman.php` | – |
| Tambah data | POST | `http://10.0.2.2/umyTI/insertTM.php` | `{"id":0,"nama":"..","alamat":"..","telpon":".."}` |
| Baca satu data | GET | `http://10.0.2.2/umyTI/baca1Teman.php?id={id}` | – |
| Ubah data | PUT | `http://10.0.2.2/umyTI/editTM.php?id={id}` | `{"id":1,"nama":"..","alamat":"..","telpon":".."}` |
| Hapus data | DELETE | `http://10.0.2.2/umyTI/deleteTM.php?id={id}` | – |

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

### 11. Tes endpoint detail di browser
`GET /umyTI/baca1Teman.php?id=1` mengembalikan satu data siswa dalam format JSON.

![GET detail API](screenshots/11-api-detail-browser.png)

### 12. READ (detail) — Halaman Detail
Mengetuk salah satu item pada Home membuka halaman Detail (nama, alamat, telpon) beserta tombol Edit dan Hapus.

![Detail](screenshots/12-detail.png)

### 13. UPDATE — Form edit
Tombol Edit (ikon pensil) membuka form yang sudah terisi data lama dari server.

![Form edit](screenshots/13-edit-form.png)

### 14. UPDATE — Hasil edit
Setelah Submit, aplikasi kembali ke Home dan data tampil dengan nilai terbaru.

![Hasil edit](screenshots/14-edit-hasil.png)

### 15. DELETE — Dialog konfirmasi
Tombol Hapus menampilkan dialog "Perhatian! Apakah yakin akan menghapus ini ?".

![Dialog hapus](screenshots/15-hapus-dialog.png)

### 16. DELETE — Hasil hapus
Setelah memilih **Ya**, data hilang dari daftar Home.

![Hasil hapus](screenshots/16-hapus-hasil.png)

### 17. Bukti perubahan di database
Tabel `teman` di phpMyAdmin setelah proses edit dan hapus.

![Database setelah edit dan hapus](screenshots/17-database-setelah-edit-hapus.png)

---

## Catatan Perubahan pada Backend

File PHP pada soal diperbaiki pada commit terpisah (versi asli tetap ada di riwayat commit):

- `insertTM.php`, `baca1Teman.php`, `editTM.php`, `deleteTM.php` memakai *prepared statement* (mencegah SQL injection) dan status HTTP 400/404/500 yang sesuai.
- `insertTM.php`: variabel `$response` yang tidak terdefinisi dihapus.
- `editTM.php`: pemanggilan `$query->close()` dihapus karena `mysqli_query` pada UPDATE mengembalikan boolean sehingga menimbulkan fatal error.
