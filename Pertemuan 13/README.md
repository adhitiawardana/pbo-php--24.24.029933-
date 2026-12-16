# Lab Sheet Pertemuan 13: Prinsip SOLID dan Clean Code

## 1. Tabel Analisis Pelanggaran SOLID & Code Smell

| No | Masalah / Code Smell | Prinsip yang Dilanggar | Perbaikan yang Dilakukan |
| :--- | :--- | :--- | :--- |
| 1 | Percabangan `if-elseif` berulang pada `Kasir::bayar()` setiap ada jenis diskon baru. | **Open/Closed Principle (OCP)** | Membuat kontrak `interface Diskon` dan memisahkan tiap jenis diskon ke class tersendiri (`DiskonPelajar`, `DiskonMember`, `TanpaDiskon`). |
| 2 | Class `Kasir` bergantung langsung pada logika konkret tipe diskon (`string $jenis`). | **Dependency Inversion Principle (DIP)** | Mengubah parameter `Kasir::bayar()` agar bergantung pada abstraksi `Diskon $d`, bukan tipe data mentah/konkret. |
| 3 | Angka persentase (`0.9`) dan potongan (`5000`) ditulis langsung di dalam logika kasir (*Magic Numbers*). | **Clean Code (Meaningful Names & Constants)** | Mengenkapsulasi aturan perhitungan ke dalam masing-masing class strategi diskon sehingga maksudnya jelas. |
| 4 | Class `Kasir` memegang dua tanggung jawab sekaligus: menghitung potongan dan memproses pembayaran. | **Single Responsibility Principle (SRP)** | Memindahkan tanggung jawab perhitungan potongan ke implementasi `Diskon`, sehingga `Kasir` fokus memproses total bayar. |
| 5 | Parameter bertipe `string` rentan salah ketik (*Primitive Obsession*, misal `'Pelajar'` vs `'pelajar'`). | **Clean Code (Type Safety)** | Menggunakan *type-hinting* objek `Diskon` pada parameter method sehingga divalidasi langsung oleh PHP. |
