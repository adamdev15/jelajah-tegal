# Product Requirements Document (PRD) — Jelajah Tegal

## 1. Informasi Dokumen

| Field | Keterangan |
|---|---|
| Nama Produk | **Jelajah Tegal** — Super-app pariwisata lokal Kota & Kabupaten Tegal |
| Versi Dokumen | 1.2 |
| Tanggal | 25 Juni 2026 |
| Status | Draft untuk Review |
| Pemilik Produk | (diisi) |
| Stakeholder | Product, Engineering, Design, Bisnis/Partnership, Marketing |
| Perubahan v1.2 | Penghapusan modul Feed Sosial, penambahan Mode Transit, Template Rute, dan Peta Pemantauan Jalur Wisata Guci Terintegrasi |

---

## 2. Ringkasan Eksekutif

Jelajah Tegal adalah aplikasi pariwisata terpadu yang menyatukan kebutuhan utama wisatawan dalam satu tempat: **menemukan destinasi wisata, kuliner khas Tegal (seperti Warteg asli, Sate Kambing Muda, Tahu Aci, Teh Poci), penginapan (hotel di Kota Tegal, homestay/villa di Guci), event lokal, serta penyewaan kendaraan**, sekaligus melakukan transaksi (tiket masuk, reservasi, belanja produk lokal) tanpa berpindah aplikasi. Nama "Jelajah Tegal" merangkum misinya untuk mendigitalkan dan mengeksplorasi potensi pariwisata serta kearifan lokal di wilayah Kota Tegal dan Kabupaten Tegal.

Pembeda utama versi ini adalah **AI Planner** yang menyusun itinerary personal lengkap berdasarkan preferensi pengguna, **Mode Transit** untuk wisatawan Pantura/stasiun, **Template Rute** siap pakai buatan admin, serta **Peta Pemantauan Jalur Wisata Guci Terintegrasi** untuk memantau kemacetan dan cuaca di area pegunungan Guci secara real-time.

Jelajah Tegal tidak memiliki modul media sosial internal (feed); pengguna dapat menyimpan itinerary buatan mereka sendiri secara privat, serta **membagikannya secara manual** ke rekan mereka melalui salinan tautan unik atau gambar/PDF hasil ekspor.

---

## 3. Latar Belakang & Masalah

Wisatawan domestik yang berkunjung ke kawasan Tegal (baik liburan ke pemandian air panas Guci, berkunjung ke Pantai Alam Indah, atau berburu kuliner Sate Kambing Muda) saat ini merencanakan perjalanan dengan menggabungkan banyak sumber yang terpisah: aplikasi peta untuk lokasi, media sosial untuk inspirasi, OTA untuk hotel, aplikasi lain untuk tiket, dan blog untuk rekomendasi kuliner. Hal ini menimbulkan beberapa masalah inti:

- Informasi destinasi di Kota dan Kabupaten Tegal tersebar dan sering tidak akurat atau tidak terkini (jam operasional, harga tiket, status event).
- Merencanakan rute harian yang efisien sulit dilakukan secara manual, terutama untuk destinasi yang berdekatan (mis. berpindah dari wisata pantai di Kota Tegal menuju kawasan pegunungan Guci).
- Tidak ada satu kanal yang menggabungkan eksplorasi destinasi lokal Tegal dengan transaksi langsung.
- Wisatawan transit (Pantura/Tol/Kereta) kesulitan menemukan kuliner khas terdekat yang cepat disajikan untuk kebutuhan persinggahan singkat.
- Jalur pegunungan menuju Guci sering mengalami kemacetan parah pada hari libur, namun wisatawan tidak memiliki akses informasi lalu lintas real-time yang terintegrasi dengan ketersediaan akomodasi di sana.

Jelajah Tegal menyelesaikan masalah ini dengan menjadi satu titik tunggal untuk menemukan, merencanakan, memesan, serta memantau kondisi lokal secara real-time.

---

## 4. Visi, Tujuan & Metrik Keberhasilan

**Visi.** Menjadi pendamping perjalanan utama untuk menjelajah Kota dan Kabupaten Tegal, dari inspirasi hingga transaksi.

**Tujuan Bisnis.**
1. Meningkatkan konversi dari "lihat destinasi" menjadi "pesan tiket/reservasi".
2. Mendigitalkan pelaku usaha pariwisata lokal Tegal melalui marketplace dan listing.
3. Menjadikan AI Planner dan Mode Transit sebagai fitur akuisisi utama.

**Metrik Keberhasilan (KPI).**

| Kategori | Metrik | Target Awal |
|---|---|---|
| Akuisisi | Monthly Active Users (MAU) | Ditetapkan saat planning kuartal |
| Engagement | % pengguna yang mengaktifkan Mode Transit | ≥ 20% pengguna aktif |
| Engagement | % pengguna yang membuat/memilih itinerary (AI/Template) | ≥ 40% pengguna aktif |
| Konversi | Conversion rate dari detail → booking | ≥ 5% |
| Monetisasi | GMV (tiket + reservasi + sewa + marketplace) | Ditetapkan per kuartal |
| Retensi | Retensi D30 | ≥ 25% |

---

## 5. Target Pengguna & Persona

**Persona 1 — Penjelajah Akhir Pekan (Weekend Explorer).** Usia 22–35, ingin trip singkat 1–2 hari dari kota terdekat (Brebes, Pemalang, Pekalongan, Cirebon, Purwokerto), butuh rekomendasi cepat dan rute efisien (mis. keliling kuliner Kota Tegal siang hari, lalu sorenya naik ke Guci untuk menikmati udara dingin).

**Persona 2 — Perencana Keluarga.** Usia 30–45, merencanakan liburan keluarga, mementingkan anggaran, fasilitas ramah anak, dan penginapan nyaman/villa di Guci atau hotel berbintang di pusat Kota Tegal.

**Persona 3 — Wisatawan Transit (Pantura & Stasiun).** Wisatawan transit yang berhenti di Stasiun Tegal atau sedang melintasi jalur Pantura/Tol Trans-Jawa, membutuhkan opsi kuliner/oleh-oleh terdekat yang cepat disajikan (instant pick up) agar tidak mengganggu jadwal perjalanan mereka.

**Persona 4 — Pelaku Usaha Lokal (sisi suplai).** Pemilik resto sate kambing muda, pemilik homestay di kawasan Guci, atau pengrajin batik Tegalan dan UMKM Tahu Aci yang ingin produknya dipasarkan secara digital.

---

## 6. Lingkup Produk (Scope)

**Termasuk (In Scope) — Rilis ini:**
- Modul Wisata, Kuliner, Penginapan, Event, Penyewaan Kendaraan, Shopping/Marketplace, Virtual Tour, Voucher.
- **Mode Transit** (Optimasi Pantura & Stasiun).
- **Template Rute** (Itinerary siap pakai dari admin).
- **Peta Pemantauan Jalur Wisata Guci Terintegrasi**.
- Penyimpanan Itinerary/Trip secara privat & berbagi trip secara **manual** (tautan / gambar).
- Transaksi: beli tiket masuk wisata, reservasi resto/penginapan, sewa kendaraan, pembelian produk oleh-oleh khas Tegal (pick up & delivery).
- **AI Planner** (integrasi lintas modul).

**Tidak Termasuk (Out of Scope) — untuk rilis ini:**
- Tiket transportasi antarkota (pesawat/kereta/bus antarprovinsi).
- Paket tur dari travel agent pihak ketiga.
- Media sosial internal (feed, follow, like, dan komentar publik).

---

## 7. Arsitektur Fitur (Ringkasan Sitemap)

Jelajah Tegal terstruktur sebagai beranda dengan modul utama plus AI Planner, Mode Transit, Template Rute, dan Peta Guci:

- **Mode Transit** — antarmuka cepat untuk mencari kuliner/oleh-oleh terdekat dari jalur transit (exit tol/stasiun) dengan pemesanan instan.
- **Template Rute** — direktori itinerary rekomendasi siap pakai yang dikurasi oleh admin.
- **Peta Pemantauan Jalur Wisata Guci Terintegrasi** — peta real-time yang memuat lalu lintas jalur Slawi-Guci, suhu, cuaca, dan okupansi villa.
- **Wisata** — destinasi wisata Tegal dengan detail kaya (virtual tour, galeri, fasilitas, event, tiket).
- **Kuliner** — restoran/tempat makan dengan menu khas (Sate Kambing Muda, Kupat Blengong, Warteg), reservasi, dan pemesanan.
- **Penginapan** — hotel di Kota Tegal, homestay/villa/camping ground di Guci dengan kamar, harga, dan reservasi.
- **Event** — event seni budaya dan festival di Tegal dengan jadwal, lokasi, dan tiket.
- **Penyewaan Kendaraan** — sewa mobil/motor (dengan sopir atau lepas kunci) dengan ketersediaan, harga, dan booking untuk mobilitas lokal.
- **Shopping / Marketplace** — produk lokal khas Tegal (Tahu Aci, Pilus, Batik Tegalan, Teh Poci) dengan opsi pick up dan delivery.
- **AI Planner (Hub Rencanakan Perjalanan)** — titik masuk dari tab bottom navigation untuk membuat/memilih plan: membuat itinerary otomatis lintas modul via AI Planner **atau** memilih Template Rute siap pakai, plus akses itinerary tersimpan.
- **Berbagi Trip Manual** — ekspor itinerary pribadi menjadi format gambar/PDF atau menyalin tautan unik untuk dibagikan secara eksternal.

---

## 8. Persyaratan Fungsional per Modul

Setiap requirement diberi ID untuk keterlacakan. Prioritas: P0 (wajib rilis), P1 (penting), P2 (opsional/menyusul).

### 8.1 Modul Wisata

| ID | Requirement | Prioritas |
|---|---|---|
| WIS-01 | Menampilkan daftar wisata terpopuler (mis. Guci, PAI), wisata terdekat (berbasis lokasi), dan hidden gems (mis. Curug Cantel) | P0 |
| WIS-02 | Pencarian wisata berdasarkan nama, kategori, dan lokasi | P0 |
| WIS-03 | Halaman detail wisata: nama, deskripsi, jam operasional | P0 |
| WIS-04 | Kategori wisata (mis. wisata alam, wisata sejarah/budaya, pantai) dengan filter | P0 |
| WIS-05 | Virtual tour 360° pada destinasi yang didukung | P1 |
| WIS-06 | Galeri foto destinasi | P0 |
| WIS-07 | Informasi fasilitas (parkir, toilet, mushola, dll.) | P1 |
| WIS-08 | Peta lokasi + navigasi/petunjuk arah | P0 |
| WIS-09 | Review & rating dari pengguna | P0 |
| WIS-10 | Daftar event yang sedang & akan berlangsung di destinasi | P1 |
| WIS-11 | Informasi tiket masuk dan pembelian tiket masuk dalam aplikasi | P0 |
| WIS-12 | Simpan ke favorit & share | P0 |

### 8.2 Modul Kuliner

| ID | Requirement | Prioritas |
|---|---|---|
| KUL-01 | Daftar kuliner terpopuler (Sate Kambing Muda, Kupat Blengong), terdekat, dan **terdekat dari wisata** (mis. kuliner di dekat PAI atau area Guci) | P0 |
| KUL-02 | Pencarian kuliner | P0 |
| KUL-03 | Detail resto: nama, foto banner, jam operasional | P0 |
| KUL-04 | Kategori (warung tradisional/Warteg, resto sate kambing, kuliner malam) | P0 |
| KUL-05 | Menu (item khas, harga) | P0 |
| KUL-06 | Peta lokasi | P0 |
| KUL-07 | Simpan favorit & share | P0 |
| KUL-08 | Reservasi meja | P1 |
| KUL-09 | Review & rating dari pengguna | P1 |

### 8.3 Modul Penginapan

| ID | Requirement | Prioritas |
|---|---|---|
| PEN-01 | Daftar penginapan terpopuler, terdekat, dan terdekat dari wisata (seperti homestay dekat Guci, hotel dekat Alun-alun Tegal) | P0 |
| PEN-02 | Pencarian penginapan | P0 |
| PEN-03 | Detail: nama, foto banner | P0 |
| PEN-04 | Kategori (hotel bintang, homestay lokal, villa Guci, camping/glamping ground) | P0 |
| PEN-05 | Daftar kamar & harga | P0 |
| PEN-06 | Peta lokasi | P0 |
| PEN-07 | Simpan favorit & share | P0 |
| PEN-08 | Reservasi/booking kamar | P0 |
| PEN-09 | Review & rating dari pengguna | P1 |

### 8.4 Modul Event

| ID | Requirement | Prioritas |
|---|---|---|
| EVT-01 | Daftar event seni budaya, konser, dan festival lokal (mis. Sedekah Laut PAI, Slawi Expo) | P0 |
| EVT-02 | Pencarian event | P0 |
| EVT-03 | Detail event: deskripsi, kategori, jadwal | P0 |
| EVT-04 | Lokasi event pada peta | P0 |
| EVT-05 | Pembelian tiket event dalam aplikasi | P0 |

### 8.5 Modul Penyewaan Kendaraan

| ID | Requirement | Prioritas |
|---|---|---|
| RENT-01 | Daftar kendaraan terpopuler, terdekat, dan terdekat dari penginapan/wisata | P0 |
| RENT-02 | Pencarian kendaraan (jenis mobil/motor, lokasi di Tegal, tanggal & durasi sewa) | P0 |
| RENT-03 | Detail kendaraan: foto, merek/model, spesifikasi, kapasitas, syarat sewa | P0 |
| RENT-04 | Kategori (mobil, motor) & opsi dengan sopir / lepas kunci (self-drive) | P0 |
| RENT-05 | Harga (per jam/per hari) & ketentuan (deposit, BBM, asuransi) | P0 |
| RENT-06 | Kalender ketersediaan berdasarkan tanggal & durasi | P0 |
| RENT-07 | Lokasi pengambilan/pengembalian + opsi antar-jemput (Stasiun Tegal / Terminal Tegal / Hotel) pada peta | P1 |
| RENT-08 | Booking dengan pilihan tanggal, durasi, dan opsi sopir | P0 |
| RENT-09 | Unggah/validasi dokumen penyewa (KTP/SIM) saat booking | P1 |
| RENT-10 | Pembayaran dalam aplikasi (termasuk deposit bila ada) | P0 |
| RENT-11 | Simpan favorit & share | P1 |
| RENT-12 | Review & rating penyedia/kendaraan | P1 |

### 8.6 Modul Shopping / Marketplace

| ID | Requirement | Prioritas |
|---|---|---|
| SHP-01 | Daftar produk terlaris (oleh-oleh khas Tegal) | P0 |
| SHP-02 | Pencarian produk khas | P0 |
| SHP-03 | Marketplace produk lokal/khas Tegal (Tahu Aci, Pilus Kletuk, Batik Tegalan, Teh Wangi Melati, kerajinan logam) | P0 |
| SHP-04 | Opsi pengambilan: pick up di toko (mis. saat lewat jalan Pantura) | P1 |
| SHP-05 | Opsi delivery oleh toko dalam radius/jarak tertentu di wilayah Tegal | P1 |
| SHP-06 | Keranjang & checkout | P0 |
| SHP-07 | Review & rating produk/penjual | P1 |

### 8.7 Modul Virtual Tour

| ID | Requirement | Prioritas |
|---|---|---|
| VT-01 | Eksplorasi destinasi Tegal dalam tampilan 360° (seperti kawasan pemandian air panas Guci atau Gedung SCS) | P1 |
| VT-02 | Tautan dari halaman detail wisata ke virtual tour | P1 |

### 8.8 Modul Voucher

| ID | Requirement | Prioritas |
|---|---|---|
| VCR-01 | Daftar voucher/promo yang tersedia | P1 |
| VCR-02 | Penerapan voucher saat checkout (tiket, reservasi, marketplace) | P1 |

### 8.9 AI Planner

| ID | Requirement | Prioritas |
|---|---|---|
| AIP-00 | Tab **AI Planner** pada bottom navigation membuka halaman hub "Rencanakan Perjalanan" untuk membuat/memilih plan, dengan dua jalur utama: (a) **Buat dengan AI** — formulir AI Planner (lihat Bagian 9) dan (b) **Pilih Template Rute** siap pakai buatan admin (lihat 8.11), serta akses cepat ke itinerary tersimpan (lihat 8.13) | P0 |
| AIP-01 | Membuat itinerary perjalanan personal lintas modul dari preferensi pengguna yang diisi melalui formulir terstruktur (bukan chat) | P0 |
| AIP-02 | Penyempurnaan itinerary dengan menyunting kembali parameter pada formulir lalu generate ulang | P0 |
| AIP-03 | Optimasi rute & jadwal harian berbasis lokasi di Tegal | P1 |
| AIP-04 | Estimasi anggaran otomatis | P1 |
| AIP-05 | Booking langsung dari itinerary | P0 |
| AIP-06 | Simpan, edit, dan share itinerary secara privat | P0 |

### 8.10 Modul Mode Transit

| ID | Requirement | Prioritas |
|---|---|---|
| TRN-01 | Toggle pengaktifan "Mode Transit" di halaman utama beranda | P0 |
| TRN-02 | Deteksi geospasial titik masuk/transit terdekat (mis. Stasiun Tegal, Exit Tol Adiwerna, Exit Tol Brebes Timur) | P0 |
| TRN-03 | Menampilkan merchant kuliner & oleh-oleh terdekat dalam radius transit (< 15 menit berkendara) | P0 |
| TRN-04 | Filter merchant berdasarkan estimasi waktu penyajian ("Siap dalam < 10 menit", "Siap dalam < 20 menit") | P1 |
| TRN-05 | Tombol pemesanan cepat dengan metode pengambilan "Instant Pick-up" (ambil tanpa turun dari kendaraan / drive-by) | P0 |
| TRN-06 | Peta rute cepat dari lokasi pengguna saat ini ke merchant transit | P0 |

### 8.11 Modul Template Rute

| ID | Requirement | Prioritas |
|---|---|---|
| TEM-01 | Menampilkan daftar template rute perjalanan siap pakai yang telah dikurasi oleh admin, dapat diakses dari hub "Rencanakan Perjalanan" (tab AI Planner, lihat AIP-00) | P0 |
| TEM-02 | Kategori template berdasarkan durasi (Setengah Hari, 1 Hari, Akhir Pekan 2D1N) dan minat (Wisata Kuliner, Wisata Alam Guci, Wisata Sejarah) | P0 |
| TEM-03 | Tampilan visual peta rute harian beserta urutan lokasinya | P0 |
| TEM-04 | Tombol "Gunakan Template" untuk menduplikasi rute tersebut ke dalam daftar Trip Pribadi pengguna | P0 |
| TEM-05 | Opsi bagi pengguna untuk mengedit rute yang diduplikasi (menambah/menghapus/menggeser item) | P0 |
| TEM-06 | Integrasi booking langsung: booking seluruh tiket/reservasi yang ada di dalam template secara kolektif | P1 |

### 8.12 Modul Peta Pemantauan Jalur Wisata Guci Terintegrasi

| ID | Requirement | Prioritas |
|---|---|---|
| MAP-01 | Tampilan peta interaktif khusus kawasan wisata Guci dan jalur utama Slawi-Guci | P0 |
| MAP-02 | Indikator kemacetan lalu lintas real-time (Lancar, Padat Merayap, Macet Total) di titik-titik rawan (mis. Tanjakan Clirit, Gerbang Retribusi) | P0 |
| MAP-03 | Widget cuaca dan suhu udara real-time di kawasan Guci | P0 |
| MAP-04 | Indikator okupansi parkir umum di lokasi wisata utama Guci | P1 |
| MAP-05 | Indikator ketersediaan homestay/villa kosong secara real-time di kawasan Guci | P1 |
| MAP-06 | Tombol alternatif rute/navigasi apabila jalur utama dinyatakan macet total atau dialihkan | P1 |

### 8.13 Modul Itinerary Pribadi & Berbagi Manual

| ID | Requirement | Prioritas |
|---|---|---|
| ITP-01 | Menyimpan itinerary pribadi hasil generate AI Planner atau duplikasi Template Rute | P0 |
| ITP-02 | Mengubah nama, tanggal, dan detail aktivitas itinerary pribadi | P0 |
| ITP-03 | Tombol "Bagikan Trip" untuk menghasilkan tautan unik (deep-link) trip tersebut | P0 |
| ITP-04 | Penerima tautan dapat melihat detail trip di browser/aplikasi dan melakukan duplikasi ke akun mereka | P0 |
| ITP-05 | Fitur "Ekspor Gambar/PDF" untuk menghasilkan ringkasan itinerary berupa gambar ringkas/infografis perjalanan yang siap dibagikan ke WhatsApp/sosial media luar | P1 |
| ITP-06 | Opsi mencetak tanda bukti reservasi terintegrasi dari seluruh item di dalam itinerary | P1 |

---

## 9. AI Planner — Spesifikasi Detail

### 9.1 Tujuan Fitur

AI Planner menghasilkan rencana perjalanan utuh (hari demi hari) yang menggabungkan wisata, kuliner, penginapan, dan event dari katalog Jelajah Tegal berdasarkan preferensi pengguna yang dikumpulkan melalui **formulir terstruktur** (bukan antarmuka percakapan/chat), lalu mengarahkan ke transaksi.

### 9.2 Alur Fungsional

1. Pengguna membuka hub "Rencanakan Perjalanan" dari tab **AI Planner** pada bottom navigation, lalu memilih jalur **Buat dengan AI** (atau memilih Template Rute, lihat 8.11).
2. Pengguna mengisi preferensi melalui **formulir terstruktur** (mis. destinasi/area, tanggal & durasi, jumlah peserta, anggaran, minat/kategori, preferensi kuliner, kebutuhan penginapan, gaya perjalanan/tempo).
3. AI Planner menghasilkan draf itinerary dari katalog Jelajah Tegal dengan optimasi rute & anggaran.
4. Pengguna menyempurnakan itinerary dengan menyesuaikan kembali parameter pada formulir lalu men-generate ulang (tanpa antarmuka chat).
5. Pengguna menyimpan itinerary secara privat, melakukan transaksi, dan/atau membagikan secara manual (link/gambar) ke rekan perjalanan.

### 9.3 Persyaratan Fungsional Detail AI Planner

| ID | Requirement | Prioritas |
|---|---|---|
| AIP-01 | Generate itinerary multi-hari yang menggabungkan ≥2 jenis modul | P0 |
| AIP-02 | Hanya merekomendasikan item yang ada di katalog Jelajah Tegal (grounded), bukan saran fiktif | P0 |
| AIP-03 | Formulir parameter yang dapat disunting kembali (nilai sebelumnya tersimpan) untuk merevisi & generate ulang itinerary tanpa mengisi dari awal | P0 |
| AIP-04 | Optimasi urutan kunjungan harian berbasis jarak/peta (mis. memperhitungkan jarak Kota Tegal - Guci) | P1 |
| AIP-05 | Hitung estimasi total biaya dan tampilkan terhadap anggaran target | P1 |
| AIP-06 | Aksi cepat dari setiap item: beli tiket / reservasi / tambah ke keranjang | P0 |
| AIP-07 | Simpan beberapa itinerary, beri nama, edit, dan duplikasi secara privat | P0 |
| AIP-08 | Share itinerary secara manual (tautan/gambar) ke kanal eksternal | P0 |
| AIP-09 | Pertimbangkan event lokal yang relevan dengan tanggal trip | P1 |
| AIP-10 | Itinerary hasil AI dapat diekspor secara manual ke format gambar/PDF (lihat Bagian 8.13) | P1 |

---

## 10. Proses Transaksi & Biaya

Setiap transaksi memuat biaya platform. Bagi pengguna, biaya yang relevan adalah **biaya admin/platform berupa nominal Rupiah** yang ditambahkan ke total pembayaran.

- **Total bayar** = harga item + biaya admin − voucher
- Pembayaran diproses via **Midtrans (QRIS, VA, e-wallet)**.

---

## 11. Persyaratan Non-Fungsional

- **Performa.** Pemuatan daftar/detail < 2 detik; pemuatan visual peta Guci & lalu lintas < 3 detik; generate AI Planner < 10 detik.
- **Ketersediaan.** Uptime layanan inti ≥ 99,5%.
- **Keamanan & Privasi.** Data pribadi terlindungi; itinerary bersifat privat secara default kecuali dibagikan manual.
- **Offline-friendly.** Itinerary yang telah disimpan dapat diakses tanpa koneksi internet (sangat penting karena sinyal di area Curug/Bumijawa kadang tidak stabil).

---

## 12. Alur Pengguna Utama (User Flows)

**Flow A — Eksplorasi & Booking Langsung.** Beranda → pilih modul (mis. Wisata) → detail → beli tiket/reservasi → konfirmasi.

**Flow B — Mode Transit.** Pengguna mengaktifkan Mode Transit di beranda → terdeteksi di sekitar Stasiun Tegal → mencari sate kambing terdekat → pilih pesanan "Instant Pick-up" (siap 15 menit) → bayar → ambil makanan saat melintasi resto.

**Flow C — Pemantauan Jalur Guci.** Beranda → buka Peta Guci → melihat indikator macet di Tanjakan Clirit → melihat widget suhu Guci saat ini → melihat villa dengan sisa kamar tersedia di peta → melakukan booking villa terdekat.

**Flow D — Template Rute.** Beranda → Template Rute → pilih "1 Hari Jelajah Kuliner Tegal" → klik "Gunakan Template" → edit rute untuk menyesuaikan waktu → simpan → bagikan link trip secara manual ke grup WhatsApp keluarga.

---

## 13. Pertimbangan Teknis

- **Platform.** Mobile-first (iOS & Android); web responsif.
- **Geospasial.** Integrasi koordinat untuk Mode Transit (radius) dan pemetaan lalu lintas Guci.
- **Data Integrasi.** Pengumpulan data kemacetan lalu lintas Guci (bisa diinput admin via panel admin, atau integrasi API pihak ketiga/peta luar).
- **Ekspor Dokumen.** Layanan backend untuk melakukan rendering dokumen/gambar untuk fitur ekspor itinerary.

---

## 14. Roadmap & Fase Rilis (Indikatif)

**Fase 1 — Fondasi (MVP).** Wisata, Kuliner, Penginapan, Event di Tegal; pencarian, detail, peta, reservasi/tiket, pembayaran.

**Fase 2 — AI Planner, Mode Transit & Penyewaan Kendaraan.** Peluncuran AI Planner, antarmuka Mode Transit (dengan opsi Instant Pick-up oleh merchant), penyewaan kendaraan lokal (motor/mobil), voucher belanja khas Tegal.

**Fase 3 — Integrasi Guci & Template Rute.** Peta Pemantauan Jalur Wisata Guci Terintegrasi (lalu lintas + cuaca + okupansi villa), modul Template Rute dari admin, serta fitur ekspor/berbagi trip manual (link/gambar/PDF).

---

## 15. Risiko & Asumsi

- *Data Kemacetan Guci Tidak Akurat* → Mitigasi: Menyediakan fitur kontribusi manual dari admin lokal (keadaan darurat jalur) selain pelacakan otomatis.
- *Merchant Transit Lambat Menyajikan* → Mitigasi: Terapkan penalti batas waktu konfirmasi pesanan di sisi Mitra jika melewati estimasi waktu penyajian yang disetujui.

---

## 16. Metrik & Analitik yang Dilacak

- Persentase pengguna yang mengaktifkan Mode Transit dan tingkat keberhasilan Instant Pick-up.
- Jumlah duplikasi Template Rute yang berhasil dilakukan oleh pengguna.
- Frekuensi pembukaan Peta Pemantauan Jalur Guci, terutama pada akhir pekan.
- Jumlah ekspor manual itinerary (tautan yang dibagikan & gambar yang diunduh).
