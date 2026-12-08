Penyatuan Data dan Perilaku: Pada pendekatan prosedural, data buku berada di array asosiatif dan proses cetaknya terpisah di luar struktur data. Pada pendekatan OOP, atribut ($judul, $penulis, $tahun) dan perilaku (info()) disatukan di dalam class Buku sehingga setiap objek membawa datanya sekaligus cara menampilkannya.

Keamanan Tipe Data dan Konsistensi Objek: Array prosedural rentan terhadap kesalahan penulisan key (misalnya 'thn' alih-alih 'tahun') atau tipe nilai yang tidak seragam. Pada class Buku, constructor mewajibkan argumen bertipe jelas (string, int) sehingga setiap objek yang dibuat memiliki struktur yang konsisten.

Kemudahan Pengembangan dan Pemeliharaan: Jika aturan format output atau penambahan properti/method baru dibutuhkan di kemudian hari, perubahan cukup dilakukan di dalam class Buku tanpa harus mengubah banyak perulangan yang tersebar.
