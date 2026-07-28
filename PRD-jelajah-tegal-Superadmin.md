# Product Requirements Document (PRD) — Jelajah Tegal (Sisi Admin Platform / Superadmin)

## 1. Informasi Dokumen

| Field              | Keterangan                                                                               |
| ------------------ | ---------------------------------------------------------------------------------------- |
| Nama Produk        | **Jelajah Tegal** — Super-app pariwisata lokal Kota & Kabupaten Tegal                    |
| Cakupan Dokumen    | **Panel Admin Platform (Superadmin & Admin Internal)**                                   |
| Dokumen Pendamping | PRD Sisi Pengguna; PRD Sisi Mitra                                                        |
| Versi Dokumen      | 1.1                                                                                      |
| Tanggal            | 25 Juni 2026                                                                             |
| Status             | Draft untuk Review                                                                       |
| Pemilik Produk     | (diisi)                                                                                  |
| Stakeholder        | Product, Engineering, Design, Operasi, Partnership, Keuangan                             |
| Perubahan v1.1     | Penghapusan moderasi Feed, penambahan modul kelola Template Rute & Pemantauan Jalur Guci |

---

## 2. Ringkasan Eksekutif

Panel Admin Platform adalah alat operator Jelajah Tegal (tim internal) untuk menjalankan platform: membuat dan mengelola akun mitra lokal (B2B), memoderasi dan mengkurasi konten pariwisata Tegal, mengawasi transaksi, memproses penarikan dana mitra (klaim manual), mengelola Template Rute resmi, menginput/memantau data lalu lintas Jalur Guci, menjalankan promo, serta memantau kesehatan dan metrik platform.

Dokumen disusun **per modul fungsi admin**: tiap modul berisi requirement-nya sendiri sehingga mudah dibaca dan dibagi tugas antar peran internal (moderator, keuangan, customer support, superadmin).

---

## 3. Ketentuan Terkait (Selaras dengan PRD Mitra & Konsumen)

1. **Akun mitra dibuat oleh admin (B2B).** Tidak ada pendaftaran mandiri mitra. Admin membuat akun mitra, mengaktifkan fitur (misalnya kuliner atau penginapan), dan mengisi data legalitas saat onboarding.
2. **Multi-fitur per mitra.** Admin dapat mengaktifkan lebih dari satu fitur untuk satu mitra.
3. **Penarikan dana via klaim manual.** Admin memproses penarikan dana mitra secara manual (transfer di luar sistem), bukan disbursement otomatis lewat Midtrans.
4. **Konten terbit langsung.** Listing mitra langsung tayang tanpa moderasi pra-tayang; platform hanya melakukan **takedown reaktif** terhadap konten yang melanggar ketentuan.

---

## 4. Peran & Hak Akses (RBAC Internal)

| Peran          | Lingkup                                              |
| -------------- | ---------------------------------------------------- |
| **Superadmin** | Akses penuh ke seluruh modul & konfigurasi platform. |

Prinsip: **least privilege**, **2FA wajib** untuk semua peran internal, dan setiap aksi sensitif tercatat di audit log.

---

## 5. Lingkup (Scope)

**Termasuk.** Akun & peran admin; manajemen mitra & akun (B2B, multi-fitur); moderasi & kurasi konten pariwisata Tegal; master data daerah (Kota & Kabupaten Tegal); manajemen pengguna konsumen; pengawasan transaksi; keuangan (komisi, rekonsiliasi) & pemrosesan klaim manual; **pengelolaan Template Rute**; **pembaruan & monitoring Jalur Guci**; voucher & promo platform; moderasi review; pengawasan AI Planner; CMS beranda; analitik & pelaporan; notifikasi & broadcast; konfigurasi sistem; audit log.

**Tidak Termasuk (rilis ini).** Disbursement otomatis via payment gateway; integrasi akuntansi pihak ketiga; moderasi media sosial internal (feed, comments, follow - ditiadakan).

---

## 6. Arsitektur Fitur (Daftar Modul)

Modul panel admin: Akun & Peran Admin, Manajemen Mitra & Akun, Moderasi & Kurasi Konten, Master Data, Manajemen Pengguna Konsumen, Pengawasan Transaksi, Keuangan & Klaim, Voucher & Promo, Moderasi Review, CMS Template Rute, Operator Peta Jalur Guci, CMS Beranda, Analitik & Pelaporan, Notifikasi & Broadcast, Konfigurasi Sistem, Audit Log & Keamanan.

Prioritas: P0 (wajib rilis), P1 (penting), P2 (opsional/menyusul). Fase: F1 (MVP), F2 (lanjut), F3 (penyempurnaan).

---

## 7. Persyaratan Fungsional per Modul

### 7.1 Akun & Peran Admin

| ID     | Requirement                                                         | Prioritas | Fase |
| ------ | ------------------------------------------------------------------- | --------- | ---- |
| ADM-01 | Login admin internal + **2FA wajib**                                | P0        | F1   |
| ADM-02 | Kelola admin internal & peran (Superadmin, Moderator, Keuangan, CS) | P0        | F1   |
| ADM-03 | Atur izin granular per peran (RBAC, least privilege)                | P0        | F1   |
| ADM-04 | Manajemen sesi & reset akses admin                                  | P1        | F1   |

### 7.2 Manajemen Mitra & Akun

| ID     | Requirement                                                                                               | Prioritas | Fase |
| ------ | --------------------------------------------------------------------------------------------------------- | --------- | ---- |
| MTR-01 | Buat akun mitra baru (B2B) + kirim kredensial/undangan ke pemilik usaha Tegal                             | P0        | F1   |
| MTR-02 | Aktifkan/nonaktifkan fitur per mitra (multi-fitur: penginapan, wisata, kuliner, event, kendaraan, produk) | P0        | F1   |
| MTR-03 | Kelola profil & status legalitas/KYC mitra (diisi saat onboarding)                                        | P0        | F1   |
| MTR-04 | Atur komisi/fee per mitra atau per kategori                                                               | P1        | F1   |
| MTR-05 | Suspend/aktifkan mitra                                                                                    | P0        | F1   |
| MTR-06 | Reset akses/kata sandi mitra                                                                              | P1        | F1   |
| MTR-07 | Daftar & pencarian mitra lokal                                                                            | P0        | F1   |
| MTR-08 | Tangani permintaan pengaktifan fitur tambahan dari mitra                                                  | P2        | F2   |

### 7.3 Moderasi & Kurasi Konten

Konten mitra **terbit langsung** tanpa antrian persetujuan pra-tayang. Platform melakukan moderasi **reaktif** (takedown) dan kurasi destinasi unggulan.

| ID     | Requirement                                                                                           | Prioritas | Fase |
| ------ | ----------------------------------------------------------------------------------------------------- | --------- | ---- |
| MOD-01 | Turunkan (takedown) konten/listing yang melanggar — konten terbit langsung, tanpa antrian persetujuan | P0        | F1   |
| MOD-02 | Tandai "terpopuler" (mis. Guci), "hidden gems" (mis. Curug Cantel), & featured                        | P1        | F1   |
| MOD-03 | Kurasi & atur urutan destinasi di beranda                                                             | P1        | F2   |

### 7.4 Master Data

| ID    | Requirement                                                                                                                                        | Prioritas | Fase |
| ----- | -------------------------------------------------------------------------------------------------------------------------------------------------- | --------- | ---- |
| MD-01 | Kelola kategori per fitur (wisata alam/edukasi, resto sate/Warteg, tipe penginapan, kategori event, kategori kendaraan, kategori produk oleh-oleh) | P0        | F1   |
| MD-02 | Kelola wilayah/area (kecamatan di Kota Tegal & Kabupaten Tegal)                                                                                    | P0        | F1   |
| MD-03 | Kelola fasilitas & tag                                                                                                                             | P0        | F1   |

### 7.5 Manajemen Pengguna Konsumen

| ID     | Requirement                       | Prioritas | Fase |
| ------ | --------------------------------- | --------- | ---- |
| USR-01 | Daftar & detail pengguna konsumen | P1        | F1   |
| USR-02 | Suspend/aktifkan pengguna         | P1        | F1   |
| USR-03 | Pencarian & dukungan pengguna     | P1        | F2   |

### 7.6 Pengawasan Transaksi

| ID     | Requirement                                                                                                                      | Prioritas | Fase |
| ------ | -------------------------------------------------------------------------------------------------------------------------------- | --------- | ---- |
| TRX-01 | Pengawasan seluruh transaksi lintas fitur (tiket wisata, reservasi, sewa kendaraan, produk oleh-oleh): pencarian, detail, status | P0        | F1   |
| TRX-02 | Proses refund & pembatalan transaksi                                                                                             | P0        | F1   |
| TRX-03 | Penanganan sengketa/dispute                                                                                                      | P1        | F2   |

### 7.7 Keuangan & Klaim

| ID     | Requirement                                                                                                 | Prioritas | Fase |
| ------ | ----------------------------------------------------------------------------------------------------------- | --------- | ---- |
| FIN-01 | Konfigurasi biaya transaksi: biaya admin (Rp, pengguna) & komisi (%, mitra) — detail di Bagian 8            | P0        | F1   |
| FIN-02 | Rekonsiliasi pembayaran masuk (Midtrans) terhadap transaksi                                                 | P0        | F1   |
| FIN-03 | Lihat saldo & mutasi per mitra                                                                              | P0        | F1   |
| FIN-04 | Laporan keuangan platform (pendapatan, komisi, penarikan)                                                   | P1        | F2   |
| KLM-01 | Antrian klaim penarikan dari mitra (status Diajukan/Diproses)                                               | P0        | F1   |
| KLM-02 | Detail klaim: mitra, nominal, rekening bank tujuan, saldo terkait                                           | P0        | F1   |
| KLM-03 | Tandai klaim Diproses lalu **Selesai** setelah transfer manual oleh tim keuangan; isi nomor referensi/bukti | P0        | F1   |
| KLM-04 | Tolak klaim dengan alasan → **saldo dikembalikan** ke mitra                                                 | P0        | F1   |
| KLM-05 | Konfigurasi minimum penarikan & aturan klaim                                                                | P1        | F1   |
| KLM-06 | Semua aksi klaim tercatat di audit log & idempoten                                                          | P0        | F1   |
| KLM-07 | Notifikasi otomatis ke mitra saat status klaim berubah                                                      | P1        | F1   |

### 7.8 Voucher & Promo Platform

| ID     | Requirement                                                      | Prioritas | Fase |
| ------ | ---------------------------------------------------------------- | --------- | ---- |
| VCR-01 | Buat & kelola kampanye voucher platform (kuota, periode, syarat) | P1        | F2   |
| VCR-02 | Pantau penggunaan voucher                                        | P1        | F2   |

### 7.9 Moderasi Review

| ID     | Requirement                                                           | Prioritas | Fase |
| ------ | --------------------------------------------------------------------- | --------- | ---- |
| REV-01 | Antrian review yang dilaporkan oleh pengguna/mitra                    | P1        | F1   |
| REV-02 | Sembunyikan/hapus review yang melanggar ketentuan + catatan kebijakan | P1        | F1   |

### 7.10 Modul CMS Template Rute

Modul ini memfasilitasi admin untuk mengelola (membuat, menyunting, menghapus) katalog rute perjalanan kurasi resmi untuk pengguna.

| ID     | Requirement                                                                                  | Prioritas | Fase |
| ------ | -------------------------------------------------------------------------------------------- | --------- | ---- |
| CMT-01 | Membuat template rute perjalanan baru (pilih item destinasi/kuliner dari katalog resmi)      | P0        | F2   |
| CMT-02 | Menyusun urutan harian, estimasi jam kunjungan, durasi, dan catatan aktivitas dalam template | P0        | F2   |
| CMT-03 | Mengatur kategori template (Kuliner Kota, Petualangan Alam Guci, Sejarah Tegal, dll.)        | P0        | F2   |
| CMT-04 | Mengaktifkan/nonaktifkan status penayangan template di aplikasi konsumen                     | P0        | F2   |
| CMT-05 | Memantau statistik penggunaan template oleh wisatawan (berapa kali diduplikasi)              | P1        | F2   |

### 7.11 Modul Operator Peta Jalur Guci

Modul ini digunakan untuk memantau, menginput, dan memperbarui informasi kondisi real-time jalur wisata Slawi-Guci.

| ID     | Requirement                                                                                                                | Prioritas | Fase |
| ------ | -------------------------------------------------------------------------------------------------------------------------- | --------- | ---- |
| CGU-01 | Input/update status lalu lintas jalur Slawi-Guci secara manual oleh admin di lapangan (Lancar, Padat Merayap, Macet Total) | P0        | F1   |
| CGU-02 | Input/update informasi cuaca dan suhu udara Guci terkini                                                                   | P0        | F1   |
| CGU-03 | Menuliskan pengumuman darurat (misal: "Tanjakan Clirit ditutup sementara karena longsor/perbaikan")                        | P0        | F1   |
| CGU-04 | Integrasi API pemantau lalu lintas pihak ketiga (bila ada) untuk otomatisasi pembaruan peta                                | P2        | F2   |
| CGU-05 | Dashboard ringkasan okupansi parkir & villa berdasarkan laporan/pembukuan terintegrasi                                     | P1        | F2   |

### 7.12 CMS Beranda

| ID     | Requirement                                                          | Prioritas | Fase |
| ------ | -------------------------------------------------------------------- | --------- | ---- |
| CMS-01 | Kelola banner & koleksi unggulan beranda (mis. banner festival Guci) | P1        | F2   |
| CMS-02 | Kelola halaman statis & pengumuman                                   | P1        | F2   |

### 7.13 Analitik & Pelaporan

| ID     | Requirement                                                                              | Prioritas | Fase |
| ------ | ---------------------------------------------------------------------------------------- | --------- | ---- |
| ANL-01 | Dashboard KPI platform (MAU, konversi, GMV, retensi, metrik AI Planner & Mode Transit)   | P1        | F2   |
| ANL-02 | Funnel per modul & ekspor data analitik                                                  | P1        | F2   |
| ANL-03 | Statistik performa pesanan Mode Transit (rata-rata waktu respon mitra, durasi penyiapan) | P1        | F2   |

### 7.14 Notifikasi & Broadcast

| ID     | Requirement                                     | Prioritas | Fase |
| ------ | ----------------------------------------------- | --------- | ---- |
| BRC-01 | Kirim notifikasi/pengumuman ke pengguna & mitra | P1        | F2   |
| BRC-02 | Kelola banner in-app                            | P2        | F2   |

### 7.15 Konfigurasi Sistem

| ID     | Requirement                                     | Prioritas | Fase |
| ------ | ----------------------------------------------- | --------- | ---- |
| CFG-01 | Pengaturan sistem global & parameter pembayaran | P1        | F2   |
| CFG-02 | Feature flags                                   | P2        | F2   |

### 7.16 Audit Log & Keamanan

| ID     | Requirement                                                                                                                                | Prioritas | Fase |
| ------ | ------------------------------------------------------------------------------------------------------------------------------------------ | --------- | ---- |
| AUD-01 | Audit log seluruh aksi sensitif (buat/suspend mitra, moderasi, komisi, klaim/transfer, refund) — aktor, aksi, waktu, nilai sebelum/sesudah | P0        | F1   |
| AUD-02 | Pencarian & filter audit log                                                                                                               | P1        | F2   |

---

## 8. Proses Transaksi: Konfigurasi Biaya & Perhitungan

Platform memungut **dua biaya** pada setiap transaksi, dengan dasar perhitungan berbeda:

- **Biaya admin/platform — ditanggung pengguna**, berupa **nominal Rupiah** (dikonfigurasi platform), ditambahkan ke total bayar pengguna.
- **Komisi — ditanggung mitra**, berupa **persentase** dari harga item (dikonfigurasi global/kategori/mitra), dipotong dari pendapatan mitra.

### 8.1 Aliran Dana

1. Pengguna membayar = harga item + biaya admin (Rp), via Midtrans.
2. Dana masuk direkonsiliasi terhadap transaksi.
3. Saat transaksi selesai:
    - **Pendapatan platform** = biaya admin (Rp) + komisi (% × harga item)
    - **Hak mitra (masuk saldo)** = harga item − komisi
4. Mitra menarik saldo via klaim manual (lihat Bagian 10).

### 8.2 Contoh

Harga item Rp 100.000, biaya admin Rp 5.000, komisi 10%:

- Pengguna membayar **Rp 105.000**
- Mitra menerima **Rp 90.000**
- Pendapatan platform **Rp 15.000** (Rp 5.000 admin + Rp 10.000 komisi)

### 8.3 Persyaratan

| ID     | Requirement                                                                                 | Prioritas | Fase |
| ------ | ------------------------------------------------------------------------------------------- | --------- | ---- |
| FEE-01 | Konfigurasi **biaya admin (Rupiah)** yang ditanggung pengguna                               | P0        | F1   |
| FEE-02 | Konfigurasi **komisi (persentase)** yang ditanggung mitra (global/kategori/mitra)           | P0        | F1   |
| FEE-03 | Perhitungan otomatis pendapatan platform & hak mitra per transaksi                          | P0        | F1   |
| FEE-04 | Tampilkan rincian per transaksi: harga, biaya admin, komisi, net mitra, pendapatan platform | P0        | F1   |
| FEE-05 | Rekonsiliasi pembayaran (Midtrans) terhadap perhitungan biaya                               | P0        | F1   |

---

## 9. Alur Kunci (Key Flows)

**Pengelolaan Peta Guci.** Admin lapangan melihat kondisi kemacetan di tanjakan Clirit → login ke panel admin → masuk modul Operator Peta Jalur Guci → memperbarui status menjadi "Macet Total" dan menuliskan keterangan rute alternatif → klik terbitkan → informasi langsung terupdate di Peta Guci aplikasi konsumen.

**Pembuatan Template Rute.** Moderator masuk modul CMS Template Rute → buat baru → pilih kategori "1 Hari Kuliner Kota Tegal" → cari destinasi (Warteg, Sate Kambing, Pantai Alam Indah) → atur urutan waktu → klik publikasikan.

---

## 10. Modul Klaim — Pemrosesan Manual (Detail)

Modul ini adalah sisi admin dari penarikan dana mitra (sisi mitra dirinci di PRD Mitra). Prosesnya **manual, tanpa Midtrans**.

**Alur.**

1. Mitra mengajukan klaim (nominal + rekening). Saldo mitra sebesar nominal **ditahan**.
2. Profil Rekening diverifikasi dan diverifikasi kelayakannya.
3. Tim Keuangan melakukan **transfer manual** ke rekening mitra (di luar sistem, via mobile/internet banking).
4. Admin menandai klaim **Selesai** dan mengisi nomor referensi/bukti transfer. Bila tidak valid, admin **menolak** dengan alasan dan saldo dikembalikan ke mitra.
5. Mitra menerima notifikasi perubahan status.

---

## 11. Persyaratan Non-Fungsional

- **Keamanan & RBAC.** Least privilege; **2FA wajib** untuk seluruh peran internal; rate limiting; sesi aman.
- **Auditability.** Semua aksi sensitif (mitra, moderasi, keuangan, klaim, refund) tercatat lengkap dan tidak dapat diubah.
- **Akurasi keuangan.** Komisi, saldo, penahanan, dan pemrosesan klaim harus konsisten, idempoten, dan dapat direkonsiliasi.
- **Performa.** Daftar & antrian dengan pagination/filter memuat < 2 detik pada data besar.
- **Lokalisasi.** Bahasa Indonesia sebagai utama.
