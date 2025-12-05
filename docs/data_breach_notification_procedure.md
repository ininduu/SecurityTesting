# Prosedur Pemberitahuan Pelanggaran Data (Data Breach Notification Procedure) PENSIS

## I. Tujuan

Dokumen ini menetapkan langkah-langkah yang harus diikuti oleh **Tim PENGEMBANG** dan **Admin PENSIS** dalam merespons, memitigasi, dan memberitahukan insiden pelanggaran data (*Data Breach*) yang melibatkan Data Pribadi Siswa atau Data Admin.

---

## II. Lingkup Data yang Dicakup

Prosedur ini berlaku untuk semua data yang disimpan dan diproses oleh sistem PENSIS, termasuk:

* **Data Identitas Siswa (DPI):** ID Siswa (QR Code), Nama, dan Kelas.
* **Data Transaksi:** Nominal dan Riwayat Pengeluaran Harian.
* **Data User:** Username dan Password dari Admin dan Toko Terenkripsi.

---

## III. Tim Respons Insiden (*Incident Response Team* - IRT)

### Peran dan Tanggung Jawab

* **Pimpinan IRT (Admin)**
    * **Tanggung Jawab Utama:** Mengawasi seluruh proses respons, otorisasi komunikasi, dan pelaporan ke institusi.
    * **Kontak:** [Kontak Admin]
* **Tim Teknis (Developer/Backend)**
    * **Tanggung Jawab Utama:** Deteksi, isolasi sistem, analisis akar masalah, dan implementasi perbaikan.
    * **Kontak:** [Kontak Developer]
* **Toko**
    * **Tanggung Jawab Utama:** Membantu identifikasi pelanggaran data di area operasional dan mengamankan akses fisik (jika relevan).
    * **Kontak:** [Kontak Toko]

---

## IV. Tahapan Respons Pelanggaran Data

### Tahap 1: Deteksi dan Verifikasi

1.  **Deteksi Insiden**
    * **Detail Aksi:** Mendeteksi aktivitas mencurigakan (contoh: *unauthorized login attempts*, volume data transfer abnormal, *error logs*).
    * **Pihak Bertanggung Jawab:** Tim Teknis (Pemantauan Log Sistem).
2.  **Verifikasi Pelanggaran**
    * **Detail Aksi:** Memastikan bahwa insiden tersebut benar-benar melibatkan akses atau pengungkapan data yang tidak sah.
    * **Pihak Bertanggung Jawab:** Tim Teknis.
3.  **Pemberitahuan Internal**
    * **Detail Aksi:** Segera memberitahu Pimpinan IRT (Admin) setelah verifikasi.
    * **Pihak Bertanggung Jawab:** Tim Teknis.

### Tahap 2: Isolasi dan Mitigasi

1.  **Isolasi Sistem**
    * **Detail Aksi:** Mengambil tindakan segera untuk menghentikan akses pelaku (contoh: mencabut hak akses, memutus koneksi server, mengisolasi bagian yang terpengaruh).
    * **Pihak Bertanggung Jawab:** Tim Teknis.
2.  **Analisis Ruang Lingkup**
    * **Detail Aksi:** Menentukan data apa saja yang terpengaruh, jumlah siswa/user yang datanya bocor, dan estimasi waktu insiden terjadi.
    * **Pihak Bertanggung Jawab:** Tim Teknis & Pimpinan IRT.
3.  **Tindakan Perbaikan Cepat**
    * **Detail Aksi:** Menutup celah keamanan yang dieksploitasi (contoh: *patching* kerentanan, *force reset password* Admin).
    * **Pihak Bertanggung Jawab:** Tim Teknis.

### Tahap 3: Keputusan Pemberitahuan (Penyesuaian untuk Enkripsi)

Pimpinan IRT harus segera memutuskan apakah pelanggaran data tersebut berpotensi menimbulkan **Risiko Tinggi** terhadap hak dan kebebasan subjek data (Siswa/Admin).

* **Risiko Rendah/Tidak Ada:** Hanya data terenkripsi bocor, dan kunci enkripsi (*Key Management*) **TIDAK** ikut bocor. Data dapat dianggap aman.
* **Risiko Tinggi:** Kombinasi data terenkripsi dan kunci enkripsi (*Key Management*) ikut bocor, **ATAU** Data Siswa (Nama/Kelas) yang tidak terenkripsi terpapar.

### Tahap 4: Pemberitahuan (*Notification*)

Pemberitahuan harus dilakukan secepat mungkin, idealnya dalam **72 jam** setelah terdeteksi.

#### 4.1. Pemberitahuan kepada Pihak Institusi (Sekolah)

Pimpinan IRT wajib memberikan laporan kepada Pimpinan Institusi, mencakup:
* Sifat pelanggaran (Apa yang terjadi).
* Kategori data pribadi yang terpengaruh (Contoh: Data siswa, data transaksi).
* Jumlah subjek data yang terpengaruh.
* Status Kunci Enkripsi: Apakah kunci enkripsi ikut terekspos.
* Langkah mitigasi yang telah dan akan diambil oleh Tim PENSIS.

#### 4.2. Pemberitahuan kepada Subjek Data (Siswa dan Toko)

Jika diputuskan Risiko Tinggi, pemberitahuan langsung kepada Siswa dan Toko yang terpengaruh harus mencakup:

* **Deskripsi Insiden:** Penjelasan singkat tentang apa yang terjadi.
* **Jenis Data yang Terpapar:** Contoh: "Nama, Kelas, dan Riwayat Transaksi Anda 2 hari terakhir."
* **Dampak Potensial:** Penjelasan risiko, terutama jika kunci enkripsi bocor (Contoh: "Data *login* Toko berpotensi untuk di-*decrypt* dan digunakan oleh pihak yang tidak bertanggung jawab.").
* **Tindakan yang Direkomendasikan:** Toko **Wajib** ganti *password* segera dan Tim Teknis **HARUS** segera mengganti kunci enkripsi dan mengenkripsi ulang data yang sensitif.
* **Kontak Pimpinan IRT:** Nomor kontak atau *email* untuk pertanyaan lebih lanjut.

---

## V. Dokumentasi dan Evaluasi

Setiap insiden, terlepas dari tingkat keparahannya, harus didokumentasikan.

* **Laporan Akhir Insiden:** Setelah insiden selesai, Tim Teknis menyusun laporan rinci (Apa, Kapan, Bagaimana, Perbaikan, dan Biaya).
* **Tinjauan Prosedur:** Pimpinan IRT meninjau prosedur keamanan dan prosedur ini untuk mengidentifikasi pelajaran yang didapat dan melakukan perbaikan sistem (misalnya: peningkatan pengelolaan kunci enkripsi atau penerapan *multi-factor authentication*).