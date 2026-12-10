# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Vika Elda Lestari |
| **NPM** | 4525210088 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 12 |
| **Tanggal** | Kamis 3 November 2026 |
| **Dosen** | Adi Wahyu Pribadi, S.Si., M.Kom. |

---

## 1. Implementasi Java

### 1.1. File: `AturanDenda.java`

**Penjelasan Kode:**
> AturanDenda adalah interface yang menjadi pedoman dasar untuk menghitung denda telat mengembalikan buku sesuai jenis anggotanya. Ada dua method di dalamnya: hitung() untuk mendapatkan besar denda dari jumlah hari terlambat, dan nama() untuk menampilkan nama aturan denda yang sedang dipakai.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](<WhatsApp Image 2026-11-28 at 16.05.10.jpeg>)
- **After** ![Sesudah](image.png)

### 1.2. File: `AturanDendaFactory.java`

**Penjelasan Kode:**
> AturanDendaFactory bertugas memilih aturan denda yang cocok untuk jenis anggota tertentu, dengan menerapkan Factory Pattern. Kelas ini mengembalikan objek denda sesuai jenisnya, yaitu mahasiswa, dosen, kehormatan, bebas, atau alumni. Kalau jenis anggota tidak dikenal atau berisi null, program akan memunculkan pesan error.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-1.png)

### 1.3. File: `DendaAlumni.java`

**Penjelasan Kode:**
> DendaAlumni mengimplementasikan interface AturanDenda untuk menghitung denda anggota alumni, dengan tarif Rp750 untuk setiap hari terlambat. Kelas ini juga mencerminkan Open-Closed Principle (OCP), karena aturan denda baru cukup ditambahkan sebagai kelas baru tanpa perlu mengubah kode di LibraryService.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-2.png)

### 1.4. File: `DendaBebas.java`

**Penjelasan Kode:**
> DendaBebas adalah implementasi AturanDenda untuk anggota kehormatan. Anggota jenis ini tidak dikenai denda, jadi seberapa lama pun terlambat, hasil perhitungannya selalu Rp0.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-3.png)

### 1.5. File: `DendaDosen.java`

**Penjelasan Kode:**
> DendaDosen mengimplementasikan AturanDenda untuk menghitung denda anggota dosen, dengan tarif Rp500 per hari terlambat. Kalau jumlah hari terlambat negatif, nilainya dianggap nol.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-4.png)

### 1.6. File: `DendaMahasiswa.java`

**Penjelasan Kode:**
> DendaMahasiswa mengimplementasikan AturanDenda untuk menghitung denda anggota mahasiswa, dengan tarif Rp1.000 per hari terlambat. Sama seperti DendaDosen, jumlah hari yang negatif dianggap nol.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-5.png)

### 1.7. File: `BookRepository.java`

**Penjelasan Kode:**
> BookRepository adalah interface untuk menerapkan Repository Pattern, yaitu memisahkan urusan penyimpanan data buku dari logika bisnis. Method yang disediakan adalah simpan() untuk menyimpan buku, cariByIsbn() untuk mencari buku lewat ISBN, cariSemua() untuk mengambil semua buku, dan kurangiStok() untuk mengurangi stok. Dengan interface ini, pengelolaan data jadi lebih teratur dan lebih mudah dikembangkan nanti.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](<WhatsApp Image 2026-11-28 at 16.05.41.jpeg>)
- **After** ![Sesudah](image-6.png)

### 1.8. File: `InMemoryBookRepository.java`

**Penjelasan Kode:**
> InMemoryBookRepository adalah implementasi BookRepository yang menyimpan data buku sementara di memori. Kelas ini punya method untuk menyimpan buku, mencari buku berdasarkan ISBN, menampilkan seluruh buku, dan mengurangi stok. Penyimpanannya memakai LinkedHashMap, sehingga urutan buku sesuai urutan saat dimasukkan.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](<WhatsApp Image 2026-11-28 at 16.06.02.jpeg>)
- **After** ![Sesudah](image-7.png)

### 1.9. File: `Repository.java`

**Penjelasan Kode:**
> Repository<T> adalah kelas generik yang bisa menyimpan data dari berbagai tipe objek. Methodnya meliputi simpan() untuk menyimpan data, cariById() untuk mencari berdasarkan ID, cariSemua() untuk mengambil semua data, hapus() untuk menghapus data, dan jumlah() untuk menghitung banyaknya data. Pencarian memakai Optional supaya hasilnya tidak berupa null, dan List.copyOf() dipakai agar data di dalam tidak bisa diubah langsung dari luar.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-8.png)

### Output

**Output Program:**

![Output Java](image-9.png)

---

## 2. Implementasi PHP

### 2.1. File: `AturanDenda.php`

**Penjelasan Kode:**
> AturanDenda adalah interface yang menjadi pedoman dasar penghitungan denda telat mengembalikan buku untuk tiap jenis anggota. Isinya dua method, yaitu hitung() untuk menghitung denda dari jumlah hari terlambat dan nama() untuk menampilkan nama aturan yang dipakai. Karena memakai interface ini, setiap jenis anggota bisa punya cara hitung denda sendiri.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-10.png)

### 2.2. File: `AturanDendaFactory.php`

**Penjelasan Kode:**
> AturanDendaFactory memilih aturan denda sesuai jenis anggota dengan Factory Pattern. Pemilihannya memakai `match`, yang mengembalikan objek denda untuk mahasiswa, dosen, kehormatan, bebas, atau alumni. Kalau jenis anggotanya tidak dikenal, program melempar InvalidArgumentException dengan pesan error.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-11.png)

### 2.3. File: `DendaAlumni.php`

**Penjelasan Kode:**
> DendaAlumni mengimplementasikan AturanDenda untuk anggota alumni, dengan denda Rp750 per hari terlambat. Kelas ini menerapkan Open-Closed Principle (OCP), karena aturan denda baru bisa ditambah lewat kelas baru tanpa mengubah kode di LibraryService.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-12.png)

### 2.4. File: `DendaBebas.php`

**Penjelasan Kode:**
> DendaBebas mengimplementasikan AturanDenda untuk anggota kehormatan yang tidak dikenai denda. Berapa pun hari keterlambatannya, hasil perhitungannya tetap Rp0.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-13.png)

### 2.5. File: `DendaDosen.php`

**Penjelasan Kode:**
> DendaDosen mengimplementasikan AturanDenda untuk anggota dosen, dengan denda Rp500 per hari terlambat. Jika hari terlambat bernilai negatif, nilainya dianggap nol.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-14.png)

### 2.6. File: `DendaMahasiswa.php`

**Penjelasan Kode:**
> DendaMahasiswa mengimplementasikan AturanDenda untuk anggota mahasiswa, dengan denda Rp1.000 per hari terlambat. Hari terlambat yang negatif juga dianggap nol.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-15.png)

### 2.7. File: `BookRepository.php`

**Penjelasan Kode:**
> BookRepository adalah interface untuk Repository Pattern, yang memisahkan penyimpanan data buku dari logika bisnis. Method-nya adalah simpan() untuk menyimpan buku, cariByIsbn() untuk mencari buku lewat ISBN, cariSemua() untuk mengambil semua buku, dan kurangiStok() untuk mengurangi stok. Dengan interface ini, pengelolaan data jadi lebih teratur dan mudah dikembangkan.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-16.png)

### 2.8. File: `InMemoryBookRepository.php`

**Penjelasan Kode:**
> InMemoryBookRepository adalah implementasi BookRepository yang menyimpan data buku sementara di memori. Kelas ini bisa menyimpan buku, mencari buku berdasarkan ISBN, menampilkan semua buku, dan mengurangi stok. Datanya disimpan dalam array, sehingga lebih sederhana dan cocok untuk latihan maupun pengujian.

**Bukti Eksekusi (Screenshot):**
- **After** ![Sesudah](image-17.png)

### 2.9. File: `KoleksiBuku.php`

**Penjelasan Kode:**
> KoleksiBuku mengelola sekumpulan buku dengan konsep Typed Collection di PHP. Kelas ini bisa menyimpan buku, mencari berdasarkan ISBN, menampilkan seluruh data, menyaring (filter) dan memetakan (map) data, menjumlahkan nilai, serta mengelompokkan buku berdasarkan kriteria tertentu. Kelas ini juga mengimplementasikan IteratorAggregate dan Countable, jadi koleksinya bisa dilooping dengan foreach dan dihitung dengan count().

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](<WhatsApp Image 2026-11-28 at 16.06.47.jpeg>)
- **After** ![Sesudah](image-18.png)

### Output

**Output Program:**

![Output PHP](image.png)

---

## 3. Kesimpulan

Pada praktikum pertemuan 12 ini, beberapa konsep PBO diterapkan di Java dan PHP, yaitu Strategy Pattern, Factory Pattern, Repository Pattern, dan Open-Closed Principle (OCP). Strategy Pattern dipakai supaya tiap jenis anggota perpustakaan punya aturan denda yang berbeda. Factory Pattern memilihkan aturan denda yang sesuai secara otomatis. Repository Pattern memisahkan pengelolaan data buku dari logika bisnis. Lewat OCP, aturan baru bisa ditambahkan tanpa mengubah kode yang sudah ada.