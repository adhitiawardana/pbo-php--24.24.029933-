# Pertemuan 6: Abstraction dan Polymorphism

## Analisis: Kapan Memilih `abstract class` dan Kapan `interface`?

### 1. Kapan Memilih `abstract class`
- **Hubungan Pewarisan Kuat ("is-a"):** Digunakan ketika beberapa class merupakan spesialisasi langsung dari konsep induk yang sama, seperti `Lingkaran`, `Persegi`, `PersegiPanjang`, dan `Segitiga` yang semuanya merupakan `BangunDatar`.
- **Kontrak + Struktur/Perilaku Bersama:** Cocok ketika class induk ingin mewajibkan method abstrak tertentu (`luas(): float` dan `keliling(): float`) sekaligus dapat menyediakan properti atau method konkret yang diwariskan.
- **Batasan Pewarisan Tunggal:** Sebuah class di PHP hanya dapat melakukan `extends` pada satu `abstract class`.

### 2. Kapan Memilih `interface`
- **Kontrak Kemampuan / Perilaku ("can-do"):** Digunakan untuk menetapkan keseragaman method yang harus dimiliki class pengimplementasi, misalnya `Notifikasi` dengan `kirim(string $pesan): string` pada `Email`, `WhatsApp`, dan `SMS`.
- **Polimorfisme Lintas Implementasi:** Memudahkan fungsi seperti `kirimSemua(array $notifikasi, string $pesan)` memanggil `$kanal->kirim($pesan)` pada berbagai jenis kanal tanpa terikat pada class konkret tertentu.
- **Dukungan Multi-Implementasi:** Sebuah class di PHP dapat mengimplementasikan (`implements`) lebih dari satu `interface` sesuai kebutuhan fitur.
