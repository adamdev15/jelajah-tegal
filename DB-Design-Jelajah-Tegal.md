# Desain Database — Jelajah Tegal (Mysql + PostGIS)

Skema relasional yang menurunkan seluruh requirement dari PRD User, Mitra, dan Superadmin Jelajah Tegal. Ditujukan untuk PostgreSQL + PostGIS (via Supabase), dengan media disimpan di Cloudflare R2 (DB hanya menyimpan URL).

## 1. Konvensi

- **Primary key**: `uuid` (`gen_random_uuid()`).
- **Waktu**: `created_at`, `updated_at` bertipe `timestamptz`; soft delete via `deleted_at` bila relevan.
- **Uang**: `BIGINT` dalam **Rupiah penuh** (tanpa desimal) untuk menghindari galat pembulatan. Persentase komisi: `NUMERIC(5,2)`.
- **Geospasial**: `geography(Point,4326)` + indeks `GIST` untuk fitur "terdekat" (mis. sate kambing dekat Guci atau hotel dekat Alun-alun Kota Tegal) dan radius transit/delivery.
- **Auth**: kredensial dikelola Supabase Auth (`auth.users`). Tabel `users`/`mitra_users`/`admin_users` menyimpan profil & peran, terhubung ke `auth.users(id)`.
- **Enum**: didefinisikan sebagai `CREATE TYPE` agar konsisten.
- **Status listing**: default **`published`** (konten terbit langsung); moderasi bersifat reaktif (`taken_down`).

```sql
-- ENUM
CREATE TYPE feature_type   AS ENUM ('wisata','kuliner','penginapan','event','kendaraan','produk');
CREATE TYPE listing_status AS ENUM ('draft','published','taken_down');
CREATE TYPE listing_badge  AS ENUM ('none','terpopuler','hidden_gems');
CREATE TYPE order_status   AS ENUM ('pending_payment','paid','confirmed','completed','cancelled','refunded','rejected');
CREATE TYPE payment_status AS ENUM ('pending','settlement','failed','expired','refunded');
CREATE TYPE claim_status   AS ENUM ('submitted','processing','completed','rejected');
CREATE TYPE ledger_type    AS ENUM ('earning','withdrawal_hold','withdrawal_complete','withdrawal_reversal','refund_adjustment');
CREATE TYPE mitra_status   AS ENUM ('active','suspended');
CREATE TYPE admin_role     AS ENUM ('superadmin', 'admin');
CREATE TYPE trip_source    AS ENUM ('ai','manual');
CREATE TYPE trip_visibility AS ENUM ('private','public');
CREATE TYPE moderatable    AS ENUM ('listing','review','trip','route_template');
CREATE TYPE traffic_level  AS ENUM ('lancar','padat_merayap','macet_total');
```

---

## 2. Domain A — Identitas & Akses

```sql
-- Konsumen (profil; kredensial di auth.users)
CREATE TABLE users (
  id          uuid PRIMARY KEY,                 -- = auth.users.id
  name        text NOT NULL,
  email       text,
  phone       text,
  avatar_url  text,
  created_at  timestamptz NOT NULL DEFAULT now()
);

-- Mitra (usaha lokal Tegal). Dibuat oleh admin (B2B); tidak ada registrasi mandiri.
CREATE TABLE mitra (
  id              uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  business_name   text NOT NULL,
  description     text,
  contact         jsonb,                         -- telp, email, sosmed
  operating_hours jsonb,
  location        geography(Point,4326),
  region_id       uuid REFERENCES regions(id),
  legal_status    text,                          -- diisi saat onboarding admin
  status          mitra_status NOT NULL DEFAULT 'active',
  created_by      uuid REFERENCES admin_users(id),
  created_at      timestamptz NOT NULL DEFAULT now(),
  updated_at      timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX idx_mitra_location ON mitra USING GIST (location);

-- Fitur aktif per mitra (multi-fitur: satu mitra bisa >1 fitur aktif, mis. penginapan + event di Guci)
CREATE TABLE mitra_features (
  id           uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id     uuid NOT NULL REFERENCES mitra(id) ON DELETE CASCADE,
  feature      feature_type NOT NULL,
  is_active    boolean NOT NULL DEFAULT true,
  activated_by uuid REFERENCES admin_users(id),
  activated_at timestamptz NOT NULL DEFAULT now(),
  UNIQUE (mitra_id, feature)
);

-- Akun/staf mitra (owner & staff)
CREATE TABLE mitra_users (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id    uuid NOT NULL REFERENCES mitra(id) ON DELETE CASCADE,
  auth_id     uuid NOT NULL,                      -- = auth.users.id
  role        text NOT NULL DEFAULT 'owner',      -- owner | staff
  permissions jsonb,                              -- batasan staf (mis. hanya check-in tiket/reservasi)
  created_at  timestamptz NOT NULL DEFAULT now(),
  UNIQUE (mitra_id, auth_id)
);

-- Admin internal platform
CREATE TABLE admin_users (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  auth_id    uuid NOT NULL UNIQUE,
  name       text NOT NULL,
  role       admin_role NOT NULL,
  is_active  boolean NOT NULL DEFAULT true,
  created_at timestamptz NOT NULL DEFAULT now()
);

-- Rekening bank mitra (untuk klaim/penarikan manual)
CREATE TABLE bank_accounts (
  id             uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id       uuid NOT NULL REFERENCES mitra(id) ON DELETE CASCADE,
  bank_name      text NOT NULL,
  account_number text NOT NULL,
  account_holder text NOT NULL,
  is_verified    boolean NOT NULL DEFAULT false,
  created_at     timestamptz NOT NULL DEFAULT now()
);
```

---

## 3. Domain B — Master Data

```sql
CREATE TABLE regions (
  id        uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  name      text NOT NULL,                        -- Jawa Tengah → Kota Tegal / Kabupaten Tegal → Kecamatan
  parent_id uuid REFERENCES regions(id),
  level     text                                  -- province | city_regency | district
);

CREATE TABLE categories (
  id        uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  feature   feature_type NOT NULL,                 -- kategori milik fitur mana
  name      text NOT NULL,                          -- mis. "wisata alam", "warung sate", "hotel"
  parent_id uuid REFERENCES categories(id)
);

CREATE TABLE facilities (
  id   uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  name text NOT NULL                                -- parkir, toilet, mushola, wifi, air panas, dll.
);
```

---

## 4. Domain C — Katalog (Listings)

Pola **base + ekstensi**: satu tabel `listings` menampung atribut bersama (pemilik, lokasi, status, rating), lalu tabel detail per tipe. Review, favorit, media, dan item trip semuanya menunjuk ke `listings.id` sehingga seragam lintas fitur.

```sql
CREATE TABLE listings (
  id           uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id     uuid NOT NULL REFERENCES mitra(id) ON DELETE CASCADE,
  type         feature_type NOT NULL,
  title        text NOT NULL,                      -- nama wisata, hotel, resto, atau produk
  description  text,
  category_id  uuid REFERENCES categories(id),
  region_id    uuid REFERENCES regions(id),
  location     geography(Point,4326),              -- untuk query "terdekat"
  operating_hours jsonb,
  status       listing_status NOT NULL DEFAULT 'published',  -- terbit langsung
  badge        listing_badge NOT NULL DEFAULT 'none',         -- terpopuler/hidden_gems
  is_featured  boolean NOT NULL DEFAULT false,
  rating_avg   numeric(2,1) NOT NULL DEFAULT 0,
  rating_count integer NOT NULL DEFAULT 0,
  published_at timestamptz,
  created_at   timestamptz NOT NULL DEFAULT now(),
  updated_at   timestamptz NOT NULL DEFAULT now(),
  deleted_at   timestamptz
);
CREATE INDEX idx_listings_location ON listings USING GIST (location);
CREATE INDEX idx_listings_type_status ON listings (type, status);

CREATE TABLE listing_media (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  url        text NOT NULL,                         -- URL R2 (presigned upload)
  kind       text NOT NULL DEFAULT 'photo',         -- photo | banner | panorama360 | video360
  sort_order integer NOT NULL DEFAULT 0
);

CREATE TABLE listing_facilities (
  listing_id  uuid REFERENCES listings(id) ON DELETE CASCADE,
  facility_id uuid REFERENCES facilities(id),
  PRIMARY KEY (listing_id, facility_id)
);

-- Ekstensi per tipe ---------------------------------------------------------
CREATE TABLE wisata_details (
  listing_id       uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE,
  has_virtual_tour boolean NOT NULL DEFAULT false,
  ticket_price     bigint,                          -- harga tiket masuk (Rupiah)
  daily_quota      integer                          -- kuota tiket per hari
);

CREATE TABLE resto_details (
  listing_id           uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE,
  accepts_reservation  boolean NOT NULL DEFAULT false,
  reservation_config   jsonb,                         -- slot/kuota meja
  is_transit_available boolean NOT NULL DEFAULT false, -- mendukung Mode Transit (Instant Pick-up)
  avg_prep_time_min    integer NOT NULL DEFAULT 15     -- rata-rata waktu penyiapan (menit)
);
CREATE TABLE menu_items (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  name       text NOT NULL,                        -- mis. Sate Cempe Lemu, Kupat Glabed
  price      bigint NOT NULL,
  photo_url  text,
  category   text
);

CREATE TABLE penginapan_details (
  listing_id uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE
  -- kategori (hotel/homestay/villa/camping) ada di listings.category_id
);
CREATE TABLE room_types (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  name       text NOT NULL,                        -- tipe kamar / tipe villa
  capacity   integer,
  base_price bigint NOT NULL,
  facilities jsonb
);

CREATE TABLE event_details (
  listing_id uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE,
  start_at   timestamptz,
  end_at     timestamptz
);
CREATE TABLE event_ticket_types (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  name       text NOT NULL,
  price      bigint NOT NULL,
  quota      integer NOT NULL
);

CREATE TABLE kendaraan_details (
  listing_id     uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE,
  with_driver    boolean NOT NULL DEFAULT false,    -- opsi dengan sopir
  self_drive     boolean NOT NULL DEFAULT true,     -- opsi lepas kunci
  deposit        bigint,
  terms          jsonb                              -- BBM, asuransi, syarat sewa
);
CREATE TABLE vehicle_units (
  id            uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id    uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  brand_model   text NOT NULL,                      -- mis. Honda Vario, Toyota Avanza
  capacity      integer,
  rate_hourly   bigint,
  rate_daily    bigint,
  pickup_point  geography(Point,4326),              -- titik ambil (Stasiun Tegal, dll)
  supports_dropoff boolean NOT NULL DEFAULT false   -- antar-jemput ke hotel
);

CREATE TABLE produk_details (
  listing_id           uuid PRIMARY KEY REFERENCES listings(id) ON DELETE CASCADE,
  pickup_available     boolean NOT NULL DEFAULT true,
  delivery_available   boolean NOT NULL DEFAULT false,
  delivery_radius_m    integer,                         -- radius delivery (meter) di wilayah Tegal
  is_transit_available boolean NOT NULL DEFAULT false, -- mendukung Mode Transit (Instant Pick-up)
  avg_prep_time_min    integer NOT NULL DEFAULT 10     -- rata-rata waktu penyiapan oleh-oleh (menit)
);
CREATE TABLE product_variants (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  name       text NOT NULL,                        -- mis. Tahu Aci Isi 20, Pilus Kletuk Kaleng
  price      bigint NOT NULL,
  stock      integer NOT NULL DEFAULT 0,
  sku        text
);
```

---

## 5. Domain D — Ketersediaan

```sql
-- Kalender ketersediaan untuk sumber daya berbasis tanggal (kamar & unit kendaraan)
CREATE TABLE availability (
  id              uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  resource_type   text NOT NULL,                    -- room_type | vehicle_unit | wisata
  resource_id     uuid NOT NULL,                    -- room_types.id / vehicle_units.id / listings.id
  date            date NOT NULL,
  available_units integer NOT NULL,                 -- sisa kamar/unit/kuota tiket
  price_override  bigint,                           -- harga musiman (overrides base price)
  is_blocked      boolean NOT NULL DEFAULT false,   -- tutup sementara (mis. perawatan)
  UNIQUE (resource_type, resource_id, date)
);
CREATE INDEX idx_availability_lookup ON availability (resource_type, resource_id, date);
```

---

## 6. Domain E — Transaksi & Pembayaran

Model **order header + items**, satu order ke satu mitra. Rincian biaya disimpan di header agar perhitungan biaya admin (Rp, user) dan komisi (%, mitra) tercatat per transaksi.

```sql
CREATE TABLE orders (
  id               uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id          uuid NOT NULL REFERENCES users(id),
  mitra_id         uuid NOT NULL REFERENCES mitra(id),
  status           order_status NOT NULL DEFAULT 'pending_payment',

  -- Rincian biaya
  subtotal         bigint NOT NULL,                 -- Σ harga item (dasar)
  admin_fee        bigint NOT NULL DEFAULT 0,       -- biaya admin (Rp) ditanggung USER
  discount         bigint NOT NULL DEFAULT 0,       -- potongan voucher
  total_paid       bigint NOT NULL,                 -- = subtotal + admin_fee − discount (dibayar user)
  commission_rate  numeric(5,2) NOT NULL,           -- % ditanggung MITRA
  commission_amount bigint NOT NULL,                -- = round(commission_rate% × subtotal)
  mitra_net        bigint NOT NULL,                 -- = subtotal − commission_amount
  platform_revenue bigint NOT NULL,                 -- = admin_fee + commission_amount

  voucher_id       uuid REFERENCES vouchers(id),
  created_at       timestamptz NOT NULL DEFAULT now(),
  paid_at          timestamptz,
  completed_at     timestamptz
);
CREATE INDEX idx_orders_user ON orders (user_id);
CREATE INDEX idx_orders_mitra ON orders (mitra_id, status);

CREATE TABLE order_items (
  id            uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  order_id      uuid NOT NULL REFERENCES orders(id) ON DELETE CASCADE,
  listing_id    uuid NOT NULL REFERENCES listings(id),
  ref_type      text,                               -- room_type|vehicle_unit|event_ticket_type|menu_item|product_variant|wisata_entry
  ref_id        uuid,
  quantity      integer NOT NULL DEFAULT 1,
  unit_price    bigint NOT NULL,
  line_total    bigint NOT NULL,
  start_at      timestamptz,                        -- check-in / mulai sewa / kunjungan / reservasi
  end_at        timestamptz,                        -- check-out / selesai sewa
  party_size    integer,                            -- reservasi meja resto
  details       jsonb
);

CREATE TABLE payments (
  id           uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  order_id     uuid NOT NULL REFERENCES orders(id),
  provider     text NOT NULL DEFAULT 'midtrans',
  provider_ref text UNIQUE,                          -- transaction id (idempotensi webhook)
  method       text,                                 -- qris | va | ewallet
  amount       bigint NOT NULL,
  status       payment_status NOT NULL DEFAULT 'pending',
  raw_payload  jsonb,
  created_at   timestamptz NOT NULL DEFAULT now(),
  updated_at   timestamptz NOT NULL DEFAULT now()
);

-- Tiket/QR (tiket masuk wisata & tiket event)
CREATE TABLE tickets (
  id            uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  order_item_id uuid NOT NULL REFERENCES order_items(id) ON DELETE CASCADE,
  qr_code       text NOT NULL UNIQUE,
  status        text NOT NULL DEFAULT 'valid',       -- valid | used | void
  checked_in_at timestamptz,
  checked_in_by uuid REFERENCES mitra_users(id)
);
```

---

## 7. Domain F — Keuangan Mitra & Klaim (Penarikan Manual)

```sql
-- Saldo termaterialisasi per mitra (sumber kebenaran tetap di ledger)
CREATE TABLE mitra_balances (
  mitra_id     uuid PRIMARY KEY REFERENCES mitra(id) ON DELETE CASCADE,
  available    bigint NOT NULL DEFAULT 0,           -- dapat ditarik (settled)
  held         bigint NOT NULL DEFAULT 0,           -- ditahan (klaim sedang diproses)
  total_earned bigint NOT NULL DEFAULT 0,
  updated_at   timestamptz NOT NULL DEFAULT now()
);

-- Buku besar mutasi saldo (idempoten, teraudit)
CREATE TABLE ledger_entries (
  id            uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id      uuid NOT NULL REFERENCES mitra(id),
  type          ledger_type NOT NULL,
  amount        bigint NOT NULL,                     -- bertanda (+/−)
  balance_after bigint NOT NULL,
  order_id      uuid REFERENCES orders(id),
  claim_id      uuid REFERENCES withdrawal_claims(id),
  created_at    timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX idx_ledger_mitra ON ledger_entries (mitra_id, created_at);

-- Klaim penarikan dana — MANUAL, tanpa Midtrans
CREATE TABLE withdrawal_claims (
  id              uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  mitra_id        uuid NOT NULL REFERENCES mitra(id),
  bank_account_id uuid NOT NULL REFERENCES bank_accounts(id),
  amount          bigint NOT NULL,
  status          claim_status NOT NULL DEFAULT 'submitted',
  reference_no    text,                              -- no. referensi transfer manual oleh tim keuangan
  proof_url       text,                              -- bukti transfer (R2)
  reject_reason   text,
  requested_at    timestamptz NOT NULL DEFAULT now(),
  processed_by    uuid REFERENCES admin_users(id),
  processed_at    timestamptz
);

-- Aturan komisi (resolusi: mitra > kategori > global)
CREATE TABLE commission_rules (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  scope       text NOT NULL,                          -- global | category | mitra
  category_id uuid REFERENCES categories(id),
  mitra_id    uuid REFERENCES mitra(id),
  rate        numeric(5,2) NOT NULL,                  -- persentase komisi
  effective_from timestamptz NOT NULL DEFAULT now()
);

-- Pengaturan platform (mis. biaya admin default, minimum penarikan)
CREATE TABLE platform_settings (
  key        text PRIMARY KEY,                        -- 'admin_fee_default', 'min_withdrawal', ...
  value      jsonb NOT NULL,
  updated_by uuid REFERENCES admin_users(id),
  updated_at timestamptz NOT NULL DEFAULT now()
);
```

---

## 8. Domain G — Engagement (Review, Favorit, Voucher)

```sql
CREATE TABLE reviews (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id    uuid NOT NULL REFERENCES users(id),
  listing_id uuid NOT NULL REFERENCES listings(id) ON DELETE CASCADE,
  rating     integer NOT NULL CHECK (rating BETWEEN 1 AND 5),
  comment    text,
  status     text NOT NULL DEFAULT 'visible',         -- visible | hidden (moderasi reaktif)
  reply_text text,                                     -- balasan mitra lokal
  replied_at timestamptz,
  created_at timestamptz NOT NULL DEFAULT now(),
  UNIQUE (user_id, listing_id)                         -- 1 review per user per listing
);
CREATE INDEX idx_reviews_listing ON reviews (listing_id);

CREATE TABLE favorites (
  user_id    uuid REFERENCES users(id) ON DELETE CASCADE,
  listing_id uuid REFERENCES listings(id) ON DELETE CASCADE,
  created_at timestamptz NOT NULL DEFAULT now(),
  PRIMARY KEY (user_id, listing_id)
);

CREATE TABLE vouchers (
  id            uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  code          text NOT NULL UNIQUE,
  scope         text NOT NULL DEFAULT 'platform',      -- platform | mitra
  mitra_id      uuid REFERENCES mitra(id),
  discount_type text NOT NULL,                          -- amount | percent
  value         bigint NOT NULL,
  quota         integer,
  used_count    integer NOT NULL DEFAULT 0,
  period_start  timestamptz,
  period_end    timestamptz,
  terms         jsonb,
  is_active     boolean NOT NULL DEFAULT true
);

CREATE TABLE voucher_usages (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  voucher_id uuid NOT NULL REFERENCES vouchers(id),
  user_id    uuid NOT NULL REFERENCES users(id),
  order_id   uuid NOT NULL REFERENCES orders(id),
  used_at    timestamptz NOT NULL DEFAULT now()
);
```

---

## 9. Domain H — Itinerary Pribadi & Template Rute

```sql
-- Itinerary Pribadi Pengguna (dibuat AI atau manual; dapat dibagikan manual)
CREATE TABLE trips (
  id                uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  owner_user_id     uuid NOT NULL REFERENCES users(id),
  title             text NOT NULL,                      -- mis. "Liburan Akhir Pekan Keliling Guci & Slawi"
  source            trip_source NOT NULL,             -- ai | manual
  forked_from_template_id uuid,                       -- relasi jika disalin dari Template Rute admin
  region_id         uuid REFERENCES regions(id),
  start_date        date,
  days_count        integer,
  budget            bigint,
  copy_count        integer NOT NULL DEFAULT 0,        -- berapa kali dibagikan/disalin
  ai_preferences    jsonb,                             -- input AI Planner (bila source=ai)
  created_at        timestamptz NOT NULL DEFAULT now(),
  updated_at        timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE trip_days (
  id         uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  trip_id    uuid NOT NULL REFERENCES trips(id) ON DELETE CASCADE,
  day_number integer NOT NULL,
  note       text
);

CREATE TABLE trip_items (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  trip_day_id uuid NOT NULL REFERENCES trip_days(id) ON DELETE CASCADE,
  listing_id  uuid NOT NULL REFERENCES listings(id),  -- item katalog Jelajah Tegal (grounding)
  sort_order  integer NOT NULL DEFAULT 0,
  start_time  time,
  duration_min integer,
  note        text
);

-- Template Rute Kurasi Resmi (Dikelola Admin)
CREATE TABLE route_templates (
  id                uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  title             text NOT NULL,                      -- mis. "1 Hari Wisata Kuliner Kota Tegal"
  description       text,
  category_id       uuid REFERENCES categories(id),
  region_id         uuid REFERENCES regions(id),
  days_count        integer NOT NULL DEFAULT 1,
  copy_count        integer NOT NULL DEFAULT 0,        -- statistik duplikasi pengguna
  is_published      boolean NOT NULL DEFAULT false,
  created_by        uuid REFERENCES admin_users(id),
  created_at        timestamptz NOT NULL DEFAULT now(),
  updated_at        timestamptz NOT NULL DEFAULT now()
);

CREATE TABLE route_template_days (
  id                uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  route_template_id uuid NOT NULL REFERENCES route_templates(id) ON DELETE CASCADE,
  day_number        integer NOT NULL,
  note              text
);

CREATE TABLE route_template_items (
  id                    uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  route_template_day_id uuid NOT NULL REFERENCES route_template_days(id) ON DELETE CASCADE,
  listing_id            uuid NOT NULL REFERENCES listings(id),
  sort_order            integer NOT NULL DEFAULT 0,
  start_time            time,
  duration_min          integer,
  note                  text
);
```

---

## 10. Domain I — Pemantauan Jalur Guci, Laporan, Audit, Notifikasi, AI Log

```sql
-- Log & Status Peta Pemantauan Jalur Wisata Guci Terintegrasi
CREATE TABLE guci_traffic_logs (
  id                  uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  segment_name        text NOT NULL,                      -- mis. "Tanjakan Clirit", "Gerbang Retribusi"
  status              traffic_level NOT NULL DEFAULT 'lancar',
  temperature_celsius integer,
  weather_condition   text,                               -- cerah, hujan, berkabut, dll.
  note                text,                               -- pesan darurat / alternatif rute
  updated_by          uuid REFERENCES admin_users(id),
  created_at          timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX idx_guci_traffic_created ON guci_traffic_logs (created_at DESC);

-- Laporan UGC (listing/review/trip/route_template) → bahan takedown reaktif
CREATE TABLE content_reports (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  reporter_id uuid REFERENCES users(id),
  target_type moderatable NOT NULL,
  target_id   uuid NOT NULL,
  reason      text,
  status      text NOT NULL DEFAULT 'open',          -- open | actioned | dismissed
  handled_by  uuid REFERENCES admin_users(id),
  created_at  timestamptz NOT NULL DEFAULT now()
);

-- Tindakan moderasi (takedown, restore, featured, badge)
CREATE TABLE moderation_actions (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  admin_id    uuid NOT NULL REFERENCES admin_users(id),
  target_type moderatable NOT NULL,
  target_id   uuid NOT NULL,
  action      text NOT NULL,                          -- takedown | restore | feature | set_badge
  reason      text,
  created_at  timestamptz NOT NULL DEFAULT now()
);

-- Audit log aksi sensitif (keuangan, klaim, moderasi, mitra, peta Guci)
CREATE TABLE audit_logs (
  id          uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  actor_type  text NOT NULL,                          -- admin | mitra | system
  actor_id    uuid,
  action      text NOT NULL,
  entity_type text NOT NULL,
  entity_id   uuid,
  before      jsonb,
  after       jsonb,
  created_at  timestamptz NOT NULL DEFAULT now()
);
CREATE INDEX idx_audit_entity ON audit_logs (entity_type, entity_id);

-- Notifikasi (user/mitra/admin)
CREATE TABLE notifications (
  id             uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  recipient_type text NOT NULL,                        -- user | mitra | admin
  recipient_id   uuid NOT NULL,
  type           text NOT NULL,
  payload        jsonb,
  read_at        timestamptz,
  created_at     timestamptz NOT NULL DEFAULT now()
);

-- Log permintaan AI Planner
CREATE TABLE ai_planner_requests (
  id           uuid PRIMARY KEY DEFAULT gen_random_uuid(),
  user_id      uuid REFERENCES users(id),
  preferences  jsonb,
  result_trip_id uuid REFERENCES trips(id),
  tokens_used  integer,
  cost         bigint,
  created_at   timestamptz NOT NULL DEFAULT now()
);
```

---

## 11. Catatan Desain Penting

**Pola Transit (Mode Transit).** Kolom `is_transit_available` dan `avg_prep_time_min` pada `resto_details` dan `produk_details` menentukan apakah merchant mendukung pesanan drive-by instan dan menampilkan estimasi waktu makanan siap diambil di UI.

**Template Rute.** Tabel `route_templates` menyimpan data master rute buatan admin. Ketika pengguna mengklik "Gunakan Template", sistem menduplikasi struktur template ke tabel `trips` dengan mengisi `forked_from_template_id`.

**Pemantauan Jalur Guci.** Data lalu lintas dan cuaca tercatat secara berkala di `guci_traffic_logs`. Query pencarian status mengambil data paling *fresh* berdasarkan `created_at DESC` per segmen jalan untuk ditampilkan pada peta interaktif konsumen.
