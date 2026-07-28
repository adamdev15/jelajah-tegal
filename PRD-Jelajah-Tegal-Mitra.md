# Product Requirements Document (PRD) — Jelajah Tegal (Sisi Mitra)

## 1. Informasi Dokumen

| Field              | Keterangan                                                                                      |
| ------------------ | ----------------------------------------------------------------------------------------------- |
| Nama Produk        | **Jelajah Tegal** — Super-app pariwisata lokal Kota & Kabupaten Tegal                           |
| Cakupan Dokumen    | **Dashboard Mitra** (sisi pelaku usaha / supply)                                                |
| Dokumen Pendamping | PRD Sisi Pengguna; PRD Sisi Admin (Superadmin)                                                  |
| Versi Dokumen      | 1.2                                                                                             |
| Tanggal            | 25 Juni 2026                                                                                    |
| Status             | Draft untuk Review                                                                              |
| Pemilik Produk     | (diisi)                                                                                         |
| Stakeholder        | Product, Engineering, Design, Operasi, Partnership, Keuangan                                    |
| Perubahan v1.2     | Penghapusan modul Feed, penambahan konfigurasi Mode Transit (Instant Pick-up & waktu persiapan) |

---

## 2. Ringkasan Eksekutif

Dashboard Mitra adalah antarmuka bagi pelaku usaha lokal di Tegal untuk mengelola listing, ketersediaan, harga, pesanan, dan keuangan mereka di Jelajah Tegal. Dokumen ini disusun **per fitur**: setiap fitur (Penginapan, Wisata, Kuliner, Event, Penyewaan Kendaraan, Produk) memiliki modulnya sendiri berisi requirement mitra untuk fitur tersebut, ditambah modul umum (Akun, Keuangan, Klaim, dll.) yang berlaku lintas-fitur.

Dokumen mengikuti tiga ketentuan khusus (lihat Bagian 3): akun mitra **dibuat oleh admin** (B2B, tanpa pendaftaran mandiri), **satu mitra dapat mengaktifkan lebih dari satu fitur**, dan penarikan dana melalui **modul Klaim manual** (bukan Midtrans).

Pembaruan pada versi ini mencakup **penghapusan fitur feed sosial** serta **penambahan fitur penanganan Mode Transit** bagi mitra kuliner (restoran/warung) dan produk (toko oleh-oleh) untuk memproses pesanan cepat (_Instant Pick-up_).

---

## 3. Ketentuan Khusus (Dasar Desain)

1. **Pendaftaran B2B oleh admin.** Tidak ada laman registrasi mitra publik. Akun mitra dibuat oleh admin pengelola platform; mitra menerima kredensial untuk login. Pengumpulan dokumen legalitas/KYC dilakukan dalam onboarding B2B oleh tim partnership lokal Jelajah Tegal.
2. **Multi-fitur per mitra.** Satu akun mitra dapat memiliki lebih dari satu fitur aktif. Contoh: mitra homestay di kawasan Guci dapat mengelola **Penginapan** sekaligus tiket **Event** lokal. Dashboard hanya menampilkan modul untuk fitur yang diaktifkan.
3. **Penarikan dana via Klaim manual.** Mitra menarik saldo dengan mengajukan **klaim** (nominal + rekening tujuan). Proses **tidak memakai Midtrans** — admin platform melakukan transfer manual lalu menandai klaim selesai.

---

## 4. Peran & Akses

| Peran             | Lingkup                                                                 |
| ----------------- | ----------------------------------------------------------------------- |
| **Mitra — Owner** | Akses penuh ke seluruh fitur aktif miliknya, termasuk keuangan & klaim. |

---

## 5. Persona Mitra

- _Mitra Homestay Guci + Event_ — mengaktifkan fitur **Penginapan** dan **Event** dalam satu akun (mis. Homestay di Guci yang menyelenggarakan trekking bersama).
- _Pengelola Wisata Alam + Penyewaan Kendaraan_ — mengaktifkan **Wisata** dan **Penyewaan Kendaraan** (mis. Destinasi wisata yang menyediakan sewa ATV atau motor).
- _Resto Sate Kambing Muda + Produk Oleh-oleh_ — mengaktifkan **Kuliner** dan **Produk** (mis. Restoran sate kambing legendaris yang juga menjual Tahu Aci mentah atau bumbu khas dalam kemasan).

---

## 6. Lingkup (Scope)

**Termasuk.** Modul per fitur (Penginapan, Wisata, Kuliner, Event, Penyewaan Kendaraan, Produk) dan modul umum (Akun & Akses, Profil Usaha, Keuangan & Saldo, Klaim/penarikan manual, Tim & Sub-akun, Notifikasi). Dukungan pengelolaan pemesanan cepat _Instant Pick-up_ (Mode Transit) untuk mitra Kuliner & Produk.

**Tidak Termasuk.** Aplikasi mobile khusus mitra (web dulu); disbursement otomatis via payment gateway; moderasi feed sosial/posting publik (fitur ditiadakan).

---

## 7. Arsitektur Fitur (Daftar Modul)

Modul dibagi dua kelompok:

- **Modul per Fitur** (Bagian 8) — muncul di dashboard sesuai fitur yang diaktifkan untuk akun mitra: Penginapan, Wisata, Kuliner, Event, Penyewaan Kendaraan, Produk. Tiap modul berisi seluruh requirement mitra untuk fitur tersebut, dari kelola listing hingga pesanan masuk.
- **Modul Umum** (Bagian 9) — berlaku untuk semua mitra apa pun fiturnya: Akun & Akses, Profil Usaha, Keuangan & Saldo, Klaim/Penarikan Dana, Tim & Sub-akun, Notifikasi.

---

## 8. Modul per Fitur

### 8.1 Modul Penginapan

| ID     | Requirement Mitra                                                                          | Prioritas |
| ------ | ------------------------------------------------------------------------------------------ | --------- |
| PNG-01 | Kelola data properti (nama, deskripsi, kategori: hotel/homestay/villa Guci/camping ground) | P0        |
| PNG-02 | Kelola tipe kamar (nama, kapasitas, fasilitas kamar)                                       | P0        |
| PNG-03 | Kelola harga per tipe kamar (termasuk harga musiman/diskon)                                | P0        |
| PNG-04 | Kelola kalender ketersediaan kamar                                                         | P0        |
| PNG-05 | Unggah & atur foto/banner properti dan kamar                                               | P0        |
| PNG-06 | Atur lokasi properti pada peta (koordinat untuk fitur "terdekat")                          | P0        |
| PNG-07 | Terbitkan listing — langsung tayang (dapat di-takedown bila melanggar)                     | P0        |
| PNG-08 | Kelola reservasi masuk: lihat, konfirmasi, tolak                                           | P0        |
| PNG-09 | Tandai check-in/check-out tamu                                                             | P1        |
| PNG-10 | Buka/tutup ketersediaan sementara                                                          | P1        |
| PNG-11 | Lihat & balas review properti                                                              | P1        |
| PNG-12 | Notifikasi reservasi baru (real-time)                                                      | P0        |

### 8.2 Modul Wisata

| ID     | Requirement Mitra                                                      | Prioritas |
| ------ | ---------------------------------------------------------------------- | --------- |
| WST-01 | Kelola detail destinasi (nama, deskripsi, jam operasional)             | P0        |
| WST-02 | Kelola kategori (wisata alam, pantai, sejarah/budaya) & fasilitas      | P0        |
| WST-03 | Kelola galeri foto & banner                                            | P0        |
| WST-04 | Unggah & kelola aset virtual tour 360                                  | P1        |
| WST-05 | Atur lokasi pada peta (koordinat)                                      | P0        |
| WST-06 | Kelola tiket masuk: harga & kuota harian                               | P0        |
| WST-07 | Terbitkan listing — langsung tayang (dapat di-takedown bila melanggar) | P0        |
| WST-08 | Kelola pesanan tiket masuk                                             | P0        |
| WST-09 | Validasi/check-in tiket masuk (pindai QR)                              | P0        |
| WST-10 | Lihat & balas review destinasi                                         | P1        |
| WST-11 | Notifikasi pesanan tiket baru (real-time)                              | P0        |

### 8.3 Modul Kuliner (Mendukung Mode Transit)

Mitra kuliner mengelola restoran, menu makanan khas Tegal, reservasi meja, dan penanganan pesanan Mode Transit.

| ID          | Requirement Mitra                                                                                                           | Prioritas |
| ----------- | --------------------------------------------------------------------------------------------------------------------------- | --------- |
| KLN-01      | Kelola profil resto (nama, deskripsi, jam operasional, kategori warung sate kambing/Warteg/kuliner khas)                    | P0        |
| KLN-02      | Kelola menu (item makanan khas Tegal, harga, foto)                                                                          | P0        |
| KLN-03      | Kelola foto & banner resto                                                                                                  | P0        |
| KLN-04      | Atur lokasi pada peta (koordinat)                                                                                           | P0        |
| KLN-05      | Kelola slot/kuota reservasi meja                                                                                            | P1        |
| KLN-06      | Terbitkan listing — langsung tayang (dapat di-takedown bila melanggar)                                                      | P0        |
| KLN-07      | Kelola reservasi masuk: konfirmasi/tolak                                                                                    | P1        |
| KLN-08      | Buka/tutup sementara (mis. penuh, libur)                                                                                    | P1        |
| KLN-09      | Lihat & balas review                                                                                                        | P1        |
| KLN-10      | Notifikasi reservasi baru (real-time)                                                                                       | P1        |
| **TRN-M01** | **Aktifkan/nonaktifkan penanganan pesanan "Mode Transit" (Instant Pick-up) pada profil resto**                              | P0        |
| **TRN-M02** | **Atur estimasi waktu penyiapan makanan per menu (mis. "Siap dalam 10 menit", "Siap dalam 20 menit")**                      | P0        |
| **TRN-M03** | **Notifikasi pesanan Mode Transit masuk (notifikasi bersuara khusus/prioritas karena berkejaran dengan waktu transit)**     | P0        |
| **TRN-M04** | **Tombol "Siap Diambil" untuk memberi notifikasi instan kepada wisatawan transit bahwa pesanan telah siap di titik jemput** | P0        |

### 8.4 Modul Event

| ID     | Requirement Mitra                                                    | Prioritas |
| ------ | -------------------------------------------------------------------- | --------- |
| EVN-01 | Buat & kelola event (judul, deskripsi, kategori)                     | P0        |
| EVN-02 | Kelola jadwal (tanggal & waktu mulai–selesai)                        | P0        |
| EVN-03 | Atur lokasi event pada peta                                          | P0        |
| EVN-04 | Kelola tiket event: jenis, harga, kuota                              | P0        |
| EVN-05 | Unggah foto & banner event                                           | P0        |
| EVN-06 | Terbitkan event — langsung tayang (dapat di-takedown bila melanggar) | P0        |
| EVN-07 | Kelola pesanan tiket event                                           | P0        |
| EVN-08 | Validasi/check-in tiket event (pindai QR)                            | P0        |
| EVN-09 | Lihat & balas review                                                 | P1        |
| EVN-10 | Notifikasi pesanan tiket baru (real-time)                            | P0        |

### 8.5 Modul Penyewaan Kendaraan

| ID     | Requirement Mitra                                                                              | Prioritas |
| ------ | ---------------------------------------------------------------------------------------------- | --------- |
| KDR-01 | Kelola unit kendaraan (merek/model, spesifikasi, kapasitas, foto)                              | P0        |
| KDR-02 | Kelola kategori (mobil/motor) & opsi dengan sopir / lepas kunci                                | P0        |
| KDR-03 | Kelola tarif (per jam/per hari) & ketentuan (deposit, BBM, asuransi)                           | P0        |
| KDR-04 | Kelola kalender ketersediaan unit                                                              | P0        |
| KDR-05 | Atur lokasi ambil/kembali + opsi antar-jemput (Stasiun Tegal, Terminal Tegal, Hotel) pada peta | P1        |
| KDR-06 | Terbitkan listing — langsung tayang (dapat di-takedown bila melanggar)                         | P0        |
| KDR-07 | Kelola booking sewa: konfirmasi/tolak                                                          | P0        |
| KDR-08 | Lihat & verifikasi dokumen penyewa (KTP/SIM)                                                   | P1        |
| KDR-09 | Tandai status serah-terima kendaraan (ambil/kembali)                                           | P1        |
| KDR-10 | Lihat & balas review                                                                           | P1        |
| KDR-11 | Notifikasi booking baru (real-time)                                                            | P0        |

### 8.6 Modul Produk (Marketplace & Oleh-oleh Khas, Mendukung Mode Transit)

Mitra toko produk lokal/oleh-oleh mengelola stok produk khas Tegal (Tahu Aci, Batik Tegalan, dll.) dan memproses pesanan delivery maupun pick-up/transit.

| ID          | Requirement Mitra                                                                               | Prioritas |
| ----------- | ----------------------------------------------------------------------------------------------- | --------- |
| PRD-01      | Kelola produk oleh-oleh (nama, deskripsi, kategori Tahu Aci/Batik Tegalan/Teh Poci/Pilus, foto) | P0        |
| PRD-02      | Kelola varian & stok                                                                            | P0        |
| PRD-03      | Kelola harga                                                                                    | P0        |
| PRD-04      | Atur opsi pengiriman: pick up di toko & delivery dalam radius tertentu di Tegal                 | P1        |
| PRD-05      | Terbitkan produk — langsung tayang (dapat di-takedown bila melanggar)                           | P0        |
| PRD-06      | Kelola pesanan: konfirmasi & update status fulfillment                                          | P0        |
| PRD-07      | Kelola pengiriman (delivery)                                                                    | P1        |
| PRD-08      | Lihat & balas review                                                                            | P1        |
| PRD-09      | Notifikasi pesanan baru (real-time)                                                             | P0        |
| **TRN-M05** | **Aktifkan/nonaktifkan penanganan pesanan Mode Transit (Instant Pick-up) untuk toko oleh-oleh** | P0        |
| **TRN-M06** | **Atur status ketersediaan kemasan paket instan (mis. "Paket Tahu Aci Box Kecil Siap Ambil")**  | P0        |

---

## 9. Modul Umum (Lintas-Fitur)

### 9.1 Akun & Akses

| ID      | Requirement                                                                                             | Prioritas |
| ------- | ------------------------------------------------------------------------------------------------------- | --------- |
| AKUN-01 | Akun mitra dibuat oleh admin platform (B2B); **tidak ada** registrasi mandiri/publik                    | P0        |
| AKUN-02 | Mitra menerima kredensial/undangan, lalu set password & login                                           | P0        |
| AKUN-03 | Login aman + reset/lupa password                                                                        | P0        |
| AKUN-04 | Lihat daftar fitur yang aktif untuk akun                                                                | P0        |
| AKUN-05 | **Multi-fitur**: satu akun dapat memiliki >1 fitur aktif; dashboard hanya menampilkan modul fitur aktif | P0        |
| AKUN-06 | Logout & manajemen sesi                                                                                 | P0        |
| AKUN-07 | Ajukan pengaktifan fitur tambahan ke admin (permintaan, bukan aktivasi mandiri)                         | P2        |

### 9.2 Profil Usaha

| ID     | Requirement                                                                             | Prioritas |
| ------ | --------------------------------------------------------------------------------------- | --------- |
| PRO-01 | Kelola profil usaha tingkat akun (nama, deskripsi, kontak)                              | P0        |
| PRO-02 | Kelola logo & banner usaha                                                              | P1        |
| PRO-03 | Lihat status verifikasi/legalitas (diisi saat onboarding oleh admin)                    | P1        |
| PRO-04 | Dukungan multi-outlet/cabang (mis. Warteg yang memiliki cabang di Slawi dan Kota Tegal) | P2        |

### 9.3 Keuangan & Saldo

| ID     | Requirement                                                                                                | Prioritas |
| ------ | ---------------------------------------------------------------------------------------------------------- | --------- |
| FIN-01 | Ringkasan pendapatan & rincian per transaksi (lintas semua fitur aktif)                                    | P0        |
| FIN-02 | Saldo: total, **tersedia** (settled, dapat ditarik), **tertahan** (pending settlement atau klaim diproses) | P0        |
| FIN-03 | Info komisi/fee platform per transaksi                                                                     | P0        |
| FIN-04 | Unduh laporan keuangan                                                                                     | P1        |

### 9.4 Klaim / Penarikan Dana

| ID     | Requirement                                                                                          | Prioritas |
| ------ | ---------------------------------------------------------------------------------------------------- | --------- |
| CLM-01 | Kelola data rekening bank (nama bank, nomor rekening, nama pemilik)                                  | P0        |
| CLM-02 | Lihat saldo tersedia untuk ditarik                                                                   | P0        |
| CLM-03 | Ajukan klaim penarikan: isi nominal & pilih rekening tujuan                                          | P0        |
| CLM-04 | Validasi nominal (≥ minimum, ≤ saldo tersedia); saldo ditahan saat diproses agar tidak ditarik ganda | P0        |
| CLM-05 | Status klaim: Diajukan → Diproses → Selesai (ditransfer) / Ditolak (dengan alasan)                   | P0        |
| CLM-06 | Riwayat klaim + detail (nominal, tanggal, status, nomor referensi/bukti transfer)                    | P0        |
| CLM-07 | Notifikasi setiap perubahan status klaim                                                             | P1        |
| CLM-08 | Batalkan klaim selama masih berstatus Diajukan                                                       | P2        |

### 9.5 Tim & Sub-akun

| ID     | Requirement                                                                                                                     | Prioritas |
| ------ | ------------------------------------------------------------------------------------------------------------------------------- | --------- |
| TIM-01 | Tambah sub-akun staf + peran (mis. staf penerima tamu homestay, staf verifikator tiket wisata, **staf pengemas order transit**) | P1        |
| TIM-02 | Batasi akses staf sesuai peran (keuangan/klaim default hanya Owner)                                                             | P1        |

### 9.6 Notifikasi

| ID       | Requirement                                                                    | Prioritas |
| -------- | ------------------------------------------------------------------------------ | --------- |
| NOTIF-01 | Pusat notifikasi: pesanan baru, review baru, status klaim, pengumuman platform | P1        |

---

## 10. Modul Klaim / Penarikan Dana — Spesifikasi Detail

Mitra menarik saldo penjualan ke rekening bank mereka secara manual (tanpa Midtrans). Proses ini diproses manual oleh tim keuangan admin Jelajah Tegal setelah diajukan dari dashboard.

---

## 11. Proses Transaksi & Komisi

Pendapatan bersih mitra = harga item dikurangi komisi platform (%). Biaya admin Rp yang dibayar pengguna adalah hak platform sepenuhnya.

---

## 12. Alur Kunci (Key Flows)

**Pesanan Mode Transit (Instant Pick-up).** Wisatawan transit memesan dari jalan tol/stasiun → notifikasi prioritas berbunyi di resto/toko → staf mengonfirmasi pesanan → staf memasak/mengemas → pesanan selesai dikemas → staf klik "Siap Diambil" → sistem mengirim notifikasi ke wisatawan → wisatawan melintasi outlet dan mengambil pesanan tanpa turun dari kendaraan → pesanan ditandai selesai.

---

## 13. Persyaratan Non-Fungsional

- **Keamanan.** Batasan hak akses keuangan hanya untuk Owner; data rekening aman.
- **Akurasi saldo.** Desain mutasi saldo berbasis ledger yang aman dan idempoten.
- **Performa.** Kecepatan penerimaan notifikasi pesanan masuk Mode Transit harus kurang dari 2 detik (real-time push notification).

---

## 14. Pertimbangan Teknis

- Notifikasi real-time menggunakan WebSocket.
- Dashboard web mitra menampilkan counter waktu mundur (timer) sisa waktu persiapan pesanan Mode Transit agar staf dapat bekerja tepat waktu.
