# Lab Sheet Pertemuan 10: UML Class Diagram dan Relasi Antarkelas

## Anggota Kelompok
1. **Muhammad Aditya Wardana** (NIM: 24.24.029933)
2. **Nama Anggota 2** (NIM: ...)
3. **Nama Anggota 3** (NIM: ...)
4. **Nama Anggota 4** (NIM: ...) *(opsional)*

## Topik Proyek
**Sistem Informasi Peminjaman Perpustakaan**

## 1. Narasi Kebutuhan Sistem
Sistem Informasi Peminjaman Perpustakaan digunakan untuk mengelola sirkulasi koleksi buku secara terkomputerisasi. Sistem ini melayani dua jenis pengguna, yaitu **Anggota** yang dapat mencari dan meminjam koleksi, serta **Petugas** yang bertugas memverifikasi transaksi dan mengelola data pustaka. Setiap **Pengguna** memiliki nomor identitas, nama lengkap, dan kontak. Dalam perpustakaan, terdapat berbagai **Koleksi** pustaka, di mana **Buku** merupakan jenis koleksi utama yang memiliki kode ISBN, judul, penulis, dan status ketersediaan. Ketika anggota ingin meminjam buku, sistem akan membuat catatan **Peminjaman** yang memuat tanggal pinjam, batas pengembalian, serta daftar buku yang dipinjam. Apabila pengembalian melewati batas waktu yang ditentukan, sistem menghitung denda secara otomatis. Selain itu, sistem memiliki fitur pencetakan laporan transaksi yang wajib mengimplementasikan standar antarmuka **CetakLaporan** agar format rekapitulasi data peminjaman seragam dan mudah diaudit oleh pihak pengelola perpustakaan.

## 2. Noun Analysis (Analisis Kata Benda)

| Kata Benda | Peran dalam Sistem | Atribut / Method Utama |
| :--- | :--- | :--- |
| **Pengguna** | Superclass (Induk) | `idPengguna`, `nama`, `kontak` |
| **Anggota** | Subclass dari Pengguna | `nim`, `statusAktif` |
| **Petugas** | Subclass dari Pengguna | `nip`, `shiftKerja` |
| **Buku** | Class Entitas Koleksi | `isbn`, `judul`, `penulis`, `tersedia` |
| **Peminjaman** | Class Transaksi | `idTransaksi`, `tanggalPinjam`, `batasKembali`, `daftarBuku` |
| **CetakLaporan** | Interface | `cetak(): string` |

## 3. Daftar Relasi pada Class Diagram
* **Generalisasi (`extends`):** `Anggota` dan `Petugas` mewarisi sifat dari `Pengguna`.
* **Realisasi (`implements`):** `Peminjaman` mengimplementasikan interface `CetakLaporan`.
* **Agregasi (`o--`):** `Peminjaman` menampung kumpulan objek `Buku` (`1` ke `1..*`).
* **Asosiasi:** `Anggota` melakukan transaksi `Peminjaman` (`1` ke `0..*`).

## 4. Daftar Berkas dalam Folder Ini
* `diagram.drawio` — File sumber *class diagram* (draw.io).
* `diagram.png` — Hasil ekspor gambar *class diagram*.
* `sistem-perpustakaan.php` — Implementasi kode PHP dari relasi class diagram.
* `lab-pertemuan-10.php` — Kode latihan cek otomatis web lab (Agregasi `Kelas` dan `Siswa`).
