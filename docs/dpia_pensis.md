# Penilaian Dampak Perlindungan Data (Data Protection Impact Assessment - DPIA) PENSIS

**Sistem Penatatan Transaksi Siswa – PENSIS**  

Dokumen ini adalah penilaian risiko formal terhadap pemrosesan data sensitif pada Sistem Penatatan Transaksi Siswa (PENSIS).

**Proyek:** Sistem Penatatan Transaksi Siswa (PENSIS)  
**Tanggal Penilaian:** 11 November 2025  
**Penilai:** Kelompok 2

---

## I. Deskripsi Pemrosesan Data

**Tujuan Pemrosesan:**  
Memfasilitasi transaksi non-tunai yang aman dan tercatat bagi Siswa di lingkungan sekolah/institusi, serta pengelolaan data transaksi oleh Admin dan Toko.

**Data yang Diproses (Data Sensitif/Penting):**  
Nama Siswa, PIN Akun Pengguna, Saldo Siswa, dan Data Transaksi Terperinci.

**Sistem yang Digunakan:**  
Aplikasi web PENSIS, database terpusat, dan penggunaan QR Code sebagai alat otorisasi.

**Konteks:**  
Data Siswa dikumpulkan dalam konteks hubungan institusional (Sekolah/Admin), yang memerlukan tingkat perlindungan dan kerahasiaan tertinggi.

---

## II. Identifikasi Kebutuhan DPIA (Kriteria Risiko Tinggi)

DPIA diwajibkan karena PENSIS memiliki fitur berisiko tinggi berikut:

1. **Pemrosesan Data Sensitif/Penting:** Pemrosesan PIN/Kata Sandi Pengguna dan Data Transaksi Keuangan Siswa.  
2. **Skala Besar:** Melibatkan data seluruh Siswa di suatu institusi.  
3. **Penggunaan Teknologi Baru/Inovatif:** Penggunaan QR Code Siswa sebagai alat otorisasi transaksi, yang perlu dinilai risikonya jika kode tersebut disalahgunakan.

---

## III. Penilaian Risiko dan Mitigasi

### A. Fitur Berisiko Tinggi 1: Enkripsi PIN dan Kata Sandi

- **Risiko Privasi:** Penyalahgunaan/Paparan Kunci Enkripsi  
  **Tingkat Risiko Awal:** Tinggi  
  **Langkah Mitigasi:** Enkripsi kustom menggunakan teknik Crypto yang mengandalkan PIN pengguna sebagai kunci dekripsi. Hal ini memisahkan data dari kunci enkripsinya (PIN), meningkatkan keamanan.

- **Risiko Privasi:** Kesalahan enkripsi akibat PIN tidak standar  
  **Tingkat Risiko Awal:** Sedang  
  **Langkah Mitigasi:** Wajib PIN 6 karakter. Validasi ketat diterapkan di Livewire (Registrasi dan Update Profil) untuk memastikan PIN sesuai standar keamanan minimum.

### B. Fitur Berisiko Tinggi 2: Penggunaan QR Code Siswa

- **Risiko Privasi:** QR Code dicuri/disalahgunakan  
  **Tingkat Risiko Awal:** Tinggi  
  **Langkah Mitigasi:** Batasan kegunaan. QR Code hanya berfungsi untuk otorisasi transaksi oleh Pengguna Toko yang sudah terautentikasi, bukan untuk akses penuh akun. Admin memiliki hak untuk mengatur ulang voucher(QR Code).

- **Risiko Privasi:** Keterkaitan data antara QR dan identitas Siswa  
  **Tingkat Risiko Awal:** Sedang  
  **Langkah Mitigasi:** Kewajiban Toko. Pengguna Toko diwajibkan memverifikasi kode secara fisik dan bertanggung jawab atas akurasi nominal input (dijelaskan dalam Syarat & Ketentuan Layanan).

### C. Fitur Berisiko Tinggi 3: Pemrosesan Data Transaksi

- **Risiko Privasi:** Akses data transaksi tidak sah  
  **Tingkat Risiko Awal:** Sedang  
  **Langkah Mitigasi:** Hak akses berlapis (Role-Based Access). Toko hanya dapat mengakses data yang relevan untuk proses transaksi mereka. Hanya Admin yang memiliki akses penuh untuk melihat, mengubah, dan menghapus seluruh data Siswa dan transaksi.

- **Risiko Privasi:** Data kadaluwarsa (ketika Siswa lulus/kembali)  
  **Tingkat Risiko Awal:** Rendah  
  **Langkah Mitigasi:** Prosedur penghapusan. Sekolah/Admin memiliki hak untuk menghapus data Siswa (soft delete dan force delete) jika data sudah tidak lagi relevan.

---

## IV. Kesimpulan DPIA dan Persetujuan

**Penilaian Dampak:**  
Setelah penerapan langkah-langkah mitigasi teknis dan administratif yang komprehensif (termasuk enkripsi, validasi PIN, dan akses berbasis role), risiko sisa (residual risk) terhadap hak dan kebebasan subjek data dianggap **Dapat Diterima (Acceptable).**

**Persetujuan:**  
Pemrosesan data dapat dilanjutkan, asalkan semua langkah mitigasi yang dicantumkan telah diterapkan dan dipatuhi secara ketat.

**Rekomendasi Tambahan (Perlu Perhatian Lanjutan):**

- Secara berkala, lakukan audit terhadap log akses data transaksi oleh Pengguna Toko untuk memverifikasi kepatuhan dan mendeteksi penyalahgunaan.  
- Lakukan tinjauan DPIA ini setiap kali ada penambahan fitur baru yang melibatkan pengumpulan data sensitif atau integrasi pihak ketiga.