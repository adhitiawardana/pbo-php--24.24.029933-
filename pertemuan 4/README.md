# Pertemuan 4: Static, Konstanta, dan Fitur OOP PHP 8

## Struktur Berkas
- `Semester.php` — Backed enum `Semester` (`ganjil`, `genap`).
- `Predikat.php` — Backed enum `Predikat` dengan `label(): string` dan `dariIpk(float $ipk): self`.
- `Mahasiswa.php` — Class `Mahasiswa` dengan `BATAS_SKS = 24`, counter `static` (`getJumlah()`), properti `public readonly string $nim`, serta *constructor promotion*.
- `Produk.php` — Class `Produk` hasil *refactor* dengan *constructor promotion* dan `totalNilai(): int`.
- `index.php` — Pengujian pembuatan objek, `Semester::from('ganjil')`, output data, serta komentar pembuktian error modifikasi `readonly`.

## Perbedaan Jumlah Baris (Sebelum vs Sesudah Refactor)
- **Class `Produk`:** Jumlah baris berkurang dibanding versi sebelumnya karena deklarasi properti di luar `__construct(...)` digabung langsung lewat *constructor promotion*.
- **Class `Mahasiswa`:** Meski *constructor promotion* menghemat baris deklarasi properti, jumlah baris bertambah karena penambahan `const BATAS_SKS`, properti/method `static` (`$jumlah` dan `getJumlah()`), modifier `readonly` pada `$nim`, serta integrasi enum pada `info()` dan `predikat()`.
- **Total folder `pertemuan-04` vs `pertemuan-02`:** Jumlah baris keseluruhan lebih banyak pada `pertemuan-04` karena adanya definisi enum (`Semester.php` dan `Predikat.php`), *header* `declare(strict_types=1)` di tiap berkas, serta komentar pembuktian error `readonly`.
