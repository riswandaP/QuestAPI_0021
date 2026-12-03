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

<img width="1919" height="1079" alt="01" src="https://github.com/user-attachments/assets/27f0d27c-2e13-41d8-a4f0-1e1e33205ab2" />


### 2. Tes endpoint GET di browser/Postman
`GET /umyTI/bacaTeman.php` mengembalikan data dalam format JSON.

<img width="1919" height="1079" alt="02" src="https://github.com/user-attachments/assets/f1c42e75-cb1a-446e-8678-46e46626f3f5" />


### 3. READ — Halaman Home (daftar siswa)
Aplikasi memanggil GET saat dibuka dan menampilkan data dalam `LazyColumn`.

<img width="1919" height="1079" alt="03" src="https://github.com/user-attachments/assets/2d872943-2306-4c5f-a2a9-e06eaf4e03be" />


### 4. Tampilan Loading
`StatusUiSiswa.Loading` ditampilkan saat data sedang diambil.

<img width="1919" height="1079" alt="04" src="https://github.com/user-attachments/assets/2766af4a-8f71-4e36-9395-5e66157847c1" />


### 5. Tampilan Error + tombol Retry
Muncul bila server mati / tidak terjangkau (`StatusUiSiswa.Error`).

<img width="1919" height="1079" alt="05" src="https://github.com/user-attachments/assets/9d92f77e-647e-4b0b-90c2-a4223778d0ac" />


### 6. CREATE — Form tambah siswa (kosong)
Tombol **Submit** nonaktif selama ada field yang kosong (validasi di `EntryViewModel`).

<img width="1919" height="1079" alt="06" src="https://github.com/user-attachments/assets/a05a7578-1cc1-4e01-bf1b-741187ff8e7e" />


### 7. CREATE — Form tambah siswa (terisi)
Setelah semua field terisi, tombol **Submit** aktif.

<img width="1919" height="1079" alt="07" src="https://github.com/user-attachments/assets/1dd88704-6e02-449d-9df7-c5ef649c308a" />


### 8. CREATE — Hasil POST
Setelah Submit, data tampil di halaman Home.

<img width="1919" height="1079" alt="08" src="https://github.com/user-attachments/assets/7948f7b1-28c5-43f3-bfc2-1312f56d0754" />


### 9. Bukti data masuk ke database
<img width="1919" height="1079" alt="Screenshot 2026-12-03 190848" src="https://github.com/user-attachments/assets/101939f0-fc7d-41be-83f8-42f4fd2dee60" />



### 10. Log request/response di Logcat
`HttpLoggingInterceptor` menampilkan request `POST insertTM.php` dan `GET bacaTeman.php`.

<img width="1919" height="1079" alt="10" src="https://github.com/user-attachments/assets/b0f5d448-eaa6-4be7-90c7-74e9f90982f1" />


### 11. Tes endpoint detail di browser
`GET /umyTI/baca1Teman.php?id=1` mengembalikan satu data siswa dalam format JSON.

<img width="1919" height="1079" alt="11" src="https://github.com/user-attachments/assets/581aa4fc-2b75-4ab5-a365-49c0135ecc6b" />


### 12. READ (detail) — Halaman Detail
Mengetuk salah satu item pada Home membuka halaman Detail (nama, alamat, telpon) beserta tombol Edit dan Hapus.

<img width="1919" height="1079" alt="12" src="https://github.com/user-attachments/assets/22c40674-fe25-4981-92ba-e5afa26b5055" />


### 13. UPDATE — Form edit
Tombol Edit (ikon pensil) membuka form yang sudah terisi data lama dari server.

<img width="1919" height="1079" alt="13" src="https://github.com/user-attachments/assets/9c17f0a0-0ea3-4562-ac72-b970cfe977fb" />


### 14. UPDATE — Hasil edit
Setelah Submit, aplikasi kembali ke Home dan data tampil dengan nilai terbaru.

<img width="1919" height="1079" alt="14" src="https://github.com/user-attachments/assets/089a21e5-2420-453b-b26e-3cd10a3e3092" />


### 15. DELETE — Dialog konfirmasi
Tombol Hapus menampilkan dialog "Perhatian! Apakah yakin akan menghapus ini ?".

<img width="1919" height="1079" alt="15" src="https://github.com/user-attachments/assets/cfeef2a7-5271-44bd-b4b9-f19dbc65d602" />


### 16. DELETE — Hasil hapus
Setelah memilih **Ya**, data hilang dari daftar Home.

<img width="1919" height="1079" alt="16" src="https://github.com/user-attachments/assets/fa17bf2e-38d6-41e5-8980-b9ef6be916e1" />


### 17. Bukti perubahan di database
Tabel `teman` di phpMyAdmin setelah proses edit dan hapus.

<img width="1919" height="1079" alt="Screenshot 2026-12-03 190351" src="https://github.com/user-attachments/assets/35e616af-99f1-4c69-833a-0f6d1d5542c9" />


---

## Catatan Perubahan pada Backend

File PHP pada soal diperbaiki pada commit terpisah (versi asli tetap ada di riwayat commit):

- `insertTM.php`, `baca1Teman.php`, `editTM.php`, `deleteTM.php` memakai *prepared statement* (mencegah SQL injection) dan status HTTP 400/404/500 yang sesuai.
- `insertTM.php`: variabel `$response` yang tidak terdefinisi dihapus.
- `editTM.php`: pemanggilan `$query->close()` dihapus karena `mysqli_query` pada UPDATE mengembalikan boolean sehingga menimbulkan fatal error.
