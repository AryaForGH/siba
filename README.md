# 🌐 Sistem Informasi Pendataan Bencana

Sistem Informasi Pendataan Bencana adalah aplikasi berbasis web yang digunakan untuk mencatat, mengelola, dan menampilkan data bencana yang terjadi di berbagai wilayah.  
Aplikasi ini mendukung input data, pencarian berdasarkan bulan/tahun, dan tampilan detail setiap bencana lengkap dengan gambar.

---

## ✨ Fitur Utama

- **Tambah Data Bencana**
  - Jenis bencana (Gempa, Banjir, Tsunami, Kebakaran, Tanah Longsor, atau Lainnya)
  - Lokasi kejadian
  - Tanggal kejadian
  - Keterangan tambahan
  - Upload foto bencana

- **Edit Data Bencana**
  - Mengubah detail data yang sudah tersimpan.

- **Hapus Data Bencana**
  - Menghapus data yang tidak diperlukan.

- **Filter Data**
  - Berdasarkan tahun dan bulan kejadian.

- **Detail Bencana**
  - Menampilkan foto dan deskripsi lengkap di halaman khusus.

---

## 🛠️ Teknologi yang Digunakan

- **Frontend**: HTML5, CSS3, Bootstrap
- **Backend**: PHP (Native)
- **Database**: MySQL
- **Server**: Apache (XAMPP/Laragon)

---

## 📂 Struktur Folder

```
project/
│
admin/
│   ├── login.php          
│   ├── index.php 
│   ├── dll.
│
├── home/
│   ├── index.php          
│   ├── detail.php         
│   ├── dll         
│
├── uploads/
│   └── bencana/           
│
├── index.php      
├── LICENSE                
├── README.md              
└── siba.sql          
```

---

## ⚙️ Instalasi

1. **Clone repository** atau download file ZIP:
   ```bash
   git clone https://github.com/AryaForGH/siba.git
   ```

2. **Import database**:
   - Buka phpMyAdmin
   - Buat database baru, misalnya `siba`
   - Import file `siba.sql`

3. **Konfigurasi koneksi database**:
   - Buka file `db.php`
   - Sesuaikan `host`, `user`, `password`, dan `database`

4. **Jalankan aplikasi**:
   - Letakkan folder di `htdocs` (jika menggunakan XAMPP)
   - Akses melalui browser:  
     ```
     http://localhost/siba/home/index.php
     ```

---

## 🖼️ Screenshot

| Halaman Utama | Detail Bencana |
| ------------- | -------------- |
| ![Home](assets/img/screenshot/home.png) | ![Detail](assets/img/screenshot/detail.png) |

| Form Tambah Data | Filter Data |
| ---------------- | ----------- |
| ![Tambah](assets/img/screenshot/tambah.png) | ![Filter](assets/img/screenshot/utama.png) |

> **Catatan:** Pastikan folder `screenshots` berisi gambar screenshot aplikasi.

---

## 📜 Lisensi

Proyek ini dirilis di bawah [MIT License](LICENSE).

---

## 📌 Catatan

- Pastikan folder `uploads/bencana` memiliki izin tulis (write permission) agar upload gambar dapat berfungsi.
- Gunakan ukuran gambar yang optimal agar loading lebih cepat.
