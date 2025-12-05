# Prosedur Penyimpanan Data (Data Retention Policy) PENSIS

## I. Tujuan

Dokumen ini menetapkan standar dan prosedur operasional PENSIS dalam menentukan jangka waktu penyimpanan **data pribadi** (Data Siswa, Data Transaksi, dan Data Admin/Toko) yang dikumpulkan. Prosedur ini bertujuan untuk memastikan kepatuhan terhadap prinsip **Storage Limitation (Pembatasan Penyimpanan)** yang mengharuskan data disimpan hanya selama diperlukan untuk tujuan pemrosesan data tersebut.

---

## II. Prinsip Pembatasan Penyimpanan (*Storage Limitation*)

Data pribadi tidak boleh disimpan lebih lama dari yang diperlukan untuk tujuan pemrosesan data. Jangka waktu penyimpanan akan ditentukan berdasarkan:

* Kebutuhan Bisnis dan Operasional (Contoh: Kebutuhan audit transaksi, pelaporan kinerja toko).
* Kewajiban Hukum dan Regulasi (Contoh: Kewajiban penyimpanan data keuangan atau audit pajak, umumnya minimal 5-7 tahun).
* Tujuan Pemrosesan Data Asli (Tujuan awal data dikumpulkan, misalnya untuk otentikasi siswa selama mereka terdaftar).

---

## III. Jangka Waktu Penyimpanan Data

### A. Data Akun Siswa (DPI)
* **Contoh Data:** Nama Siswa, ID Siswa (QR Code), Kelas.
* **Tujuan Pemrosesan:** Identifikasi dan Otentikasi Siswa untuk Transaksi dan Pemantauan Batas Harian.
* **Jangka Waktu:** Selama Siswa **Aktif** terdaftar di institusi (hingga kelulusan).
* **Prosedur Akhir:** Penghapusan (*Hard Deletion*) atau Anominimasi ID Siswa.

### B. Data Transaksi Siswa
* **Contoh Data:** Nominal, Waktu Transaksi, ID Admin/Toko.
* **Tujuan Pemrosesan:** Audit Keuangan Internal, Pelaporan, dan Analisis Historis Kinerja Toko.
* **Jangka Waktu:** Minimal **7 Tahun** (Sesuai regulasi audit/keuangan, terhitung dari tanggal transaksi).
* **Prosedur Akhir:** Anominimasi data, menyisakan data agregat dan anonim.

### C. Data Akun Admin/Toko
* **Contoh Data:** Username, Nama **Admin**, Role (Super/**Toko**).
* **Tujuan Pemrosesan:** Otentikasi dan Otorisasi Pengelola Sistem.
* **Jangka Waktu:** Selama Akun **Aktif** digunakan untuk mengelola sistem.
* **Prosedur Akhir:** Penghapusan Keras (*Hard Deletion*) 6 bulan setelah **Admin** tidak bertugas.

### D. Log Aktivitas Sistem
* **Contoh Data:** Log Login, Log Pindai QR, Log Error.
* **Tujuan Pemrosesan:** Keamanan Sistem, *Troubleshooting*, dan Audit Kepatuhan.
* **Jangka Waktu:** **1 Tahun**.
* **Prosedur Akhir:** Penghapusan Otomatis (*Purge*) oleh sistem.

---

## IV. Prosedur Penghapusan atau Anominimasi

PENSIS menerapkan mekanisme otomatis untuk mengelola data setelah melewati batas waktu penyimpanan yang telah ditentukan:

### 1. Hard Deletion (Penghapusan Keras)

* **Definisi:** Penghapusan data secara **permanen** dari semua sistem aktif dan salinan *backup*.
* **Penerapan:** Diterapkan pada **Log Aktivitas Sistem** dan **Data Akun Admin/Toko** setelah masa retensi berakhir.

### 2. Anominimasi (*Data Anonymization*)

* **Definisi:** Proses menghapus atau memodifikasi semua **pengenal pribadi** (*DPI*) sehingga subjek data (Siswa) **tidak dapat lagi diidentifikasi**, namun data transaksinya tetap dapat digunakan untuk tujuan statistik/audit.
* **Penerapan:** Diterapkan pada **Data Transaksi Siswa** setelah batas 7 tahun berakhir. ID Siswa akan diubah menjadi ID Anonim.

---

## V. Tanggung Jawab

* **Admin:** Bertanggung jawab untuk meninjau dan menyetujui jadwal retensi data secara tahunan.
* **Tim Teknis (Developer/Backend):** Bertanggung jawab untuk mengembangkan dan menjalankan skrip otomatis (*cron job*) yang secara berkala meninjau data yang melewati batas retensi dan menjalankan proses penghapusan atau anominimasi yang sesuai.