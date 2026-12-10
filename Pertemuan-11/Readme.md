# LAPORAN PRAKTIKUM PEMROGRAMAN BERBASIS OBJEK

| Informasi Praktikan | Keterangan |
| :--- | :--- |
| **Nama** | Vika Elda Lestari |
| **NPM** | 4525210088 |
| **Kelas** | A |
| **Mata Kuliah** | Pemrograman Berbasis Objek (PBO) |
| **Pertemuan** | 11 - Generic, Typed Collection, dan Unit Testing |
| **Tanggal** | Kamis 10 November 2026 |
| **Dosen** | Adi Wahyu Pribadi, S.Si., M.Kom. |

---

## 1. Implementasi Java

### 1.1. File: `Repository.java`

**Penjelasan Kode:**
> Repository adalah kelas generik yang dibuat supaya bisa dipakai untuk berbagai tipe data. Ada empat bagian yang dilengkapi di file ini:
> - **TODO 1:** Data disimpan di dalam LinkedHashMap dengan ID sebagai kunci, jadi setiap data bisa dibedakan dengan jelas.
> - **TODO 2:** Pencarian dilakukan lewat ID. Kalau datanya ada, data itu dikembalikan, dan kalau tidak ada hasilnya Optional.empty().
> - **TODO 3:** Semua data yang tersimpan diambil dan dikembalikan sebagai List yang tidak bisa diubah.
> - **TODO 4:** Penghapusan dilakukan berdasarkan ID. Hasilnya true kalau data berhasil dihapus, dan false kalau ID-nya tidak ada.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](imager.png)
- **After** ![Sesudah](image.png)

### 1.2. File: `RepositoryTest.java`

**Penjelasan Kode:**
> RepositoryTest berisi unit test untuk kelas Repository, ditulis dengan JUnit 5. Pengujian yang dilengkapi:
> - **TODO 1:** Memastikan data yang disimpan bisa ditemukan lagi lewat ID yang sama.
> - **TODO 2:** Mencari dengan ID yang tidak ada, dan hasilnya harus kosong.
> - **TODO 3:** Memastikan data yang sudah disimpan benar-benar hilang setelah dihapus.
> - **TODO 4:** Repository yang masih kosong harus menunjukkan jumlah data nol.
> - **TODO 5:** Daftar data yang dikembalikan tidak boleh bisa diubah, dicek dengan mencoba menambahkan data baru ke dalamnya.
> - **TODO 6:** Pengujian tambahan, yaitu jumlah data bertambah setelah menyimpan, data dengan ID yang sama menggantikan data lama, dan menghapus ID yang tidak ada menghasilkan false.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](imagen.png)
- **After** ![Sesudah](image-1.png)

---

## 2. Implementasi PHP

### 2.1. File: `KoleksiBuku.php`

**Penjelasan Kode:**
> KoleksiBuku adalah kelas untuk mengelola kumpulan buku dengan konsep Typed Collection di PHP. Bagian yang dilengkapi:
> - **TODO 1:** Buku disimpan ke dalam koleksi dengan ISBN sebagai kunci.
> - **TODO 2:** Buku dicari lewat ISBN. Kalau ada, objek bukunya dikembalikan, dan kalau tidak ada hasilnya null.
> - **TODO 3:** Buku disaring dengan array_filter() sesuai kondisi tertentu, misalnya hanya buku yang stoknya masih ada.
> - **TODO 4:** Data buku diubah ke bentuk lain dengan array_map(), misalnya untuk mengambil semua judul buku.
> - **TODO 5:** Nilai dari seluruh buku dijumlahkan dengan array_reduce(), misalnya untuk menghitung total stok.
> - **TODO 6:** Buku dikelompokkan berdasarkan kriteria tertentu, misalnya nama penulis.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](imagek.png)
- **After** ![Sesudah](image-2.png)
### 2.2. File: `KoleksiBukuTest.php`

**Penjelasan Kode:**
> KoleksiBukuTest berisi unit test untuk kelas KoleksiBuku, ditulis dengan PHPUnit. Pengujian yang dilengkapi:
> - **TODO 1:** Memastikan buku yang disimpan bisa ditemukan lagi lewat ISBN-nya.
> - **TODO 2:** Mencari dengan ISBN yang tidak ada, dan hasilnya harus null.
> - **TODO 3:** Koleksi yang masih kosong harus punya jumlah nol.
> - **TODO 4:** Fungsi filter diuji supaya hanya buku yang memenuhi kondisi yang ikut terpilih.
> - **TODO 5:** Fungsi penjumlahan diuji supaya total stok seluruh buku sesuai dengan yang diharapkan.
> - **TODO 6:** Pengujian tambahan, yaitu ISBN yang sama menggantikan data lama, fungsi map berhasil mengambil judul buku, fungsi group berhasil mengelompokkan buku per penulis, data bisa dibaca dengan foreach, dan stok negatif memunculkan exception seperti yang diharapkan.

**Bukti Eksekusi (Screenshot):**
- **Before** ![Sebelum](imagep.png)
- **After** ![Sesudah](image-3.png)![Sesudah](image-4.png)![Sesudah](image-5.png)


---

## 3. Kesimpulan

Praktikum pertemuan 11 membahas Generic di Java dan Typed Collection di PHP, serta unit testing. Di Java, materi ini dipraktikkan lewat kelas Repository yang bisa dipakai untuk berbagai tipe data, lalu diuji dengan JUnit 5. Di PHP, materi dipraktikkan lewat kelas KoleksiBuku yang mengelola kumpulan buku dengan array dan beberapa fungsi pengolah data, lalu diuji dengan PHPUnit supaya setiap method terbukti bekerja sesuai tugasnya. Dari praktikum ini saya jadi paham cara mengelola kumpulan objek, memakai tipe data yang tepat, dan menguji program agar lebih rapi dan mudah dicek.