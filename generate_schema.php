<?php

$migrationContent = '<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. admin_users
        Schema::create(\'admin_users\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'auth_id\')->unique()->constrained(\'users\')->onDelete(\'cascade\'); // relasi ke users (Breeze default id = bigint)
            $table->string(\'name\');
            $table->string(\'role\'); // superadmin, admin
            $table->boolean(\'is_active\')->default(true);
            $table->timestamps();
        });

        // wilayah
        Schema::create(\'wilayah\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'name\');
            $table->uuid(\'parent_id\')->nullable();
            $table->string(\'level\')->nullable(); // province | city_regency | district
            $table->foreign(\'parent_id\')->references(\'id\')->on(\'wilayah\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // fasilitas
        Schema::create(\'fasilitas\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'name\');
            $table->timestamps();
        });

        // 2. mitra
        Schema::create(\'mitra\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'business_name\');
            $table->text(\'description\')->nullable();
            $table->json(\'contact\')->nullable();
            $table->json(\'operating_hours\')->nullable();
            $table->geometry(\'location\', \'point\', 4326)->nullable();
            $table->uuid(\'region_id\')->nullable();
            $table->string(\'legal_status\')->nullable();
            $table->string(\'status\')->default(\'active\');
            $table->uuid(\'created_by\')->nullable();
            
            $table->foreign(\'region_id\')->references(\'id\')->on(\'wilayah\')->onDelete(\'set null\');
            $table->foreign(\'created_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 3. fitur_mitra
        Schema::create(\'fitur_mitra\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->string(\'feature\'); // wisata, kuliner, penginapan, event, kendaraan, produk
            $table->boolean(\'is_active\')->default(true);
            $table->uuid(\'activated_by\')->nullable();
            $table->timestamp(\'activated_at\')->useCurrent();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->foreign(\'activated_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->unique([\'mitra_id\', \'feature\']);
            $table->timestamps();
        });

        // 4. mitra_users
        Schema::create(\'mitra_users\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->foreignId(\'user_id\')->constrained(\'users\')->onDelete(\'cascade\'); 
            $table->string(\'role\')->default(\'owner\'); // owner | staff
            $table->json(\'permissions\')->nullable();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->unique([\'mitra_id\', \'user_id\']);
            $table->timestamps();
        });

        // 5. rekening_bank
        Schema::create(\'rekening_bank\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->string(\'bank_name\');
            $table->string(\'account_number\');
            $table->string(\'account_holder\');
            $table->boolean(\'is_verified\')->default(false);
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 6. kategori
        Schema::create(\'kategori\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'feature\'); // wisata, kuliner...
            $table->string(\'name\');
            $table->uuid(\'parent_id\')->nullable();
            
            $table->foreign(\'parent_id\')->references(\'id\')->on(\'kategori\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 7. katalog
        Schema::create(\'katalog\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->string(\'type\'); // wisata, kuliner...
            $table->string(\'title\');
            $table->text(\'description\')->nullable();
            $table->uuid(\'category_id\')->nullable();
            $table->uuid(\'region_id\')->nullable();
            $table->geometry(\'location\', \'point\', 4326)->nullable();
            $table->json(\'operating_hours\')->nullable();
            $table->string(\'status\')->default(\'published\'); // draft, published, taken_down
            $table->string(\'badge\')->default(\'none\'); // none, terpopuler, hidden_gems
            $table->boolean(\'is_featured\')->default(false);
            $table->decimal(\'rating_avg\', 3, 1)->default(0);
            $table->integer(\'rating_count\')->default(0);
            $table->timestamp(\'published_at\')->nullable();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->foreign(\'category_id\')->references(\'id\')->on(\'kategori\')->onDelete(\'set null\');
            $table->foreign(\'region_id\')->references(\'id\')->on(\'wilayah\')->onDelete(\'set null\');
            $table->timestamps();
            $table->softDeletes();
            
            $table->index([\'type\', \'status\']);
        });

        // 8. media_katalog
        Schema::create(\'media_katalog\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'url\');
            $table->string(\'kind\')->default(\'photo\'); // photo, banner, panorama360, video360
            $table->integer(\'sort_order\')->default(0);
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 9. fasilitas_katalog
        Schema::create(\'fasilitas_katalog\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\');
            $table->uuid(\'fasilitas_id\');
            
            $table->primary([\'katalog_id\', \'fasilitas_id\']);
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->foreign(\'fasilitas_id\')->references(\'id\')->on(\'fasilitas\')->onDelete(\'cascade\');
        });

        // 10. Ekstensi Katalog
        Schema::create(\'detail_wisata\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            $table->boolean(\'has_virtual_tour\')->default(false);
            $table->bigInteger(\'ticket_price\')->nullable();
            $table->integer(\'daily_quota\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'detail_kuliner\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            $table->boolean(\'accepts_reservation\')->default(false);
            $table->json(\'reservation_config\')->nullable();
            $table->boolean(\'is_transit_available\')->default(false);
            $table->integer(\'avg_prep_time_min\')->default(15);
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'item_menu\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'name\');
            $table->bigInteger(\'price\');
            $table->string(\'photo_url\')->nullable();
            $table->string(\'category\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'detail_penginapan\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            // additional fields if any
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'tipe_kamar\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'name\');
            $table->integer(\'capacity\')->nullable();
            $table->bigInteger(\'base_price\');
            $table->json(\'facilities\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'detail_event\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            $table->timestamp(\'start_at\')->nullable();
            $table->timestamp(\'end_at\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'tipe_tiket_event\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'name\');
            $table->bigInteger(\'price\');
            $table->integer(\'quota\');
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'detail_kendaraan\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            $table->boolean(\'with_driver\')->default(false);
            $table->boolean(\'self_drive\')->default(true);
            $table->bigInteger(\'deposit\')->nullable();
            $table->json(\'terms\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'unit_kendaraan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'brand_model\');
            $table->integer(\'capacity\')->nullable();
            $table->bigInteger(\'rate_hourly\')->nullable();
            $table->bigInteger(\'rate_daily\')->nullable();
            $table->geometry(\'pickup_point\', \'point\', 4326)->nullable();
            $table->boolean(\'supports_dropoff\')->default(false);
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'detail_produk\', function (Blueprint $table) {
            $table->uuid(\'katalog_id\')->primary();
            $table->boolean(\'pickup_available\')->default(true);
            $table->boolean(\'delivery_available\')->default(false);
            $table->integer(\'delivery_radius_m\')->nullable();
            $table->boolean(\'is_transit_available\')->default(false);
            $table->integer(\'avg_prep_time_min\')->default(10);
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        Schema::create(\'varian_produk\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'katalog_id\');
            $table->string(\'name\');
            $table->bigInteger(\'price\');
            $table->integer(\'stock\')->default(0);
            $table->string(\'sku\')->nullable();
            
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 16. ketersediaan
        Schema::create(\'ketersediaan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'resource_type\');
            $table->uuid(\'resource_id\');
            $table->date(\'date\');
            $table->integer(\'available_units\');
            $table->bigInteger(\'price_override\')->nullable();
            $table->boolean(\'is_blocked\')->default(false);
            
            $table->unique([\'resource_type\', \'resource_id\', \'date\']);
            $table->timestamps();
        });

        // 17. voucer
        Schema::create(\'voucer\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'code\')->unique();
            $table->string(\'scope\')->default(\'platform\'); // platform | mitra
            $table->uuid(\'mitra_id\')->nullable();
            $table->string(\'discount_type\'); // amount | percent
            $table->bigInteger(\'value\');
            $table->integer(\'quota\')->nullable();
            $table->integer(\'used_count\')->default(0);
            $table->timestamp(\'period_start\')->nullable();
            $table->timestamp(\'period_end\')->nullable();
            $table->json(\'terms\')->nullable();
            $table->boolean(\'is_active\')->default(true);
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 18. pesanan
        Schema::create(\'pesanan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'user_id\')->constrained(\'users\')->onDelete(\'cascade\');
            $table->uuid(\'mitra_id\');
            $table->string(\'status\')->default(\'pending_payment\');
            $table->bigInteger(\'subtotal\');
            $table->bigInteger(\'admin_fee\')->default(0);
            $table->bigInteger(\'discount\')->default(0);
            $table->bigInteger(\'total_paid\');
            $table->decimal(\'commission_rate\', 5, 2);
            $table->bigInteger(\'commission_amount\');
            $table->bigInteger(\'mitra_net\');
            $table->bigInteger(\'platform_revenue\');
            $table->uuid(\'voucher_id\')->nullable();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->foreign(\'voucher_id\')->references(\'id\')->on(\'voucer\')->onDelete(\'set null\');
            $table->timestamp(\'paid_at\')->nullable();
            $table->timestamp(\'completed_at\')->nullable();
            $table->timestamps();
        });

        // 19. item_pesanan
        Schema::create(\'item_pesanan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'pesanan_id\');
            $table->uuid(\'katalog_id\');
            $table->string(\'ref_type\')->nullable();
            $table->uuid(\'ref_id\')->nullable();
            $table->integer(\'quantity\')->default(1);
            $table->bigInteger(\'unit_price\');
            $table->bigInteger(\'line_total\');
            $table->timestamp(\'start_at\')->nullable();
            $table->timestamp(\'end_at\')->nullable();
            $table->integer(\'party_size\')->nullable();
            $table->json(\'details\')->nullable();
            
            $table->foreign(\'pesanan_id\')->references(\'id\')->on(\'pesanan\')->onDelete(\'cascade\');
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 20. pembayaran
        Schema::create(\'pembayaran\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'pesanan_id\');
            $table->string(\'provider\')->default(\'midtrans\');
            $table->string(\'provider_ref\')->unique()->nullable();
            $table->string(\'method\')->nullable();
            $table->bigInteger(\'amount\');
            $table->string(\'status\')->default(\'pending\');
            $table->json(\'raw_payload\')->nullable();
            
            $table->foreign(\'pesanan_id\')->references(\'id\')->on(\'pesanan\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 21. tiket
        Schema::create(\'tiket\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'item_pesanan_id\');
            $table->string(\'qr_code\')->unique();
            $table->string(\'status\')->default(\'valid\'); // valid | used | void
            $table->timestamp(\'checked_in_at\')->nullable();
            $table->uuid(\'checked_in_by\')->nullable();
            
            $table->foreign(\'item_pesanan_id\')->references(\'id\')->on(\'item_pesanan\')->onDelete(\'cascade\');
            $table->foreign(\'checked_in_by\')->references(\'id\')->on(\'mitra_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 22. saldo_mitra
        Schema::create(\'saldo_mitra\', function (Blueprint $table) {
            $table->uuid(\'mitra_id\')->primary();
            $table->bigInteger(\'available\')->default(0);
            $table->bigInteger(\'held\')->default(0);
            $table->bigInteger(\'total_earned\')->default(0);
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 23. klaim_penarikan
        Schema::create(\'klaim_penarikan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->uuid(\'rekening_bank_id\');
            $table->bigInteger(\'amount\');
            $table->string(\'status\')->default(\'submitted\');
            $table->string(\'reference_no\')->nullable();
            $table->string(\'proof_url\')->nullable();
            $table->text(\'reject_reason\')->nullable();
            $table->timestamp(\'requested_at\')->useCurrent();
            $table->uuid(\'processed_by\')->nullable();
            $table->timestamp(\'processed_at\')->nullable();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->foreign(\'rekening_bank_id\')->references(\'id\')->on(\'rekening_bank\')->onDelete(\'cascade\');
            $table->foreign(\'processed_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 24. entri_buku_besar
        Schema::create(\'entri_buku_besar\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'mitra_id\');
            $table->string(\'type\');
            $table->bigInteger(\'amount\');
            $table->bigInteger(\'balance_after\');
            $table->uuid(\'pesanan_id\')->nullable();
            $table->uuid(\'klaim_id\')->nullable();
            
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'cascade\');
            $table->foreign(\'pesanan_id\')->references(\'id\')->on(\'pesanan\')->onDelete(\'set null\');
            $table->foreign(\'klaim_id\')->references(\'id\')->on(\'klaim_penarikan\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 25. aturan_komisi
        Schema::create(\'aturan_komisi\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'scope\'); // global, category, mitra
            $table->uuid(\'category_id\')->nullable();
            $table->uuid(\'mitra_id\')->nullable();
            $table->decimal(\'rate\', 5, 2);
            $table->timestamp(\'effective_from\')->useCurrent();
            
            $table->foreign(\'category_id\')->references(\'id\')->on(\'kategori\')->onDelete(\'set null\');
            $table->foreign(\'mitra_id\')->references(\'id\')->on(\'mitra\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 26. pengaturan_platform
        Schema::create(\'pengaturan_platform\', function (Blueprint $table) {
            $table->string(\'key\')->primary();
            $table->json(\'value\');
            $table->uuid(\'updated_by\')->nullable();
            
            $table->foreign(\'updated_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 27. ulasan
        Schema::create(\'ulasan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'user_id\')->constrained(\'users\')->onDelete(\'cascade\');
            $table->uuid(\'katalog_id\');
            $table->integer(\'rating\');
            $table->text(\'comment\')->nullable();
            $table->string(\'status\')->default(\'visible\');
            $table->text(\'reply_text\')->nullable();
            $table->timestamp(\'replied_at\')->nullable();
            
            $table->unique([\'user_id\', \'katalog_id\']);
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 28. favorit
        Schema::create(\'favorit\', function (Blueprint $table) {
            $table->foreignId(\'user_id\')->constrained(\'users\')->onDelete(\'cascade\');
            $table->uuid(\'katalog_id\');
            
            $table->primary([\'user_id\', \'katalog_id\']);
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 29. penggunaan_voucer
        Schema::create(\'penggunaan_voucer\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'voucer_id\');
            $table->foreignId(\'user_id\')->constrained(\'users\')->onDelete(\'cascade\');
            $table->uuid(\'pesanan_id\');
            $table->timestamp(\'used_at\')->useCurrent();
            
            $table->foreign(\'voucer_id\')->references(\'id\')->on(\'voucer\')->onDelete(\'cascade\');
            $table->foreign(\'pesanan_id\')->references(\'id\')->on(\'pesanan\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 30. templat_rute
        Schema::create(\'templat_rute\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'title\');
            $table->text(\'description\')->nullable();
            $table->uuid(\'category_id\')->nullable();
            $table->uuid(\'region_id\')->nullable();
            $table->integer(\'days_count\')->default(1);
            $table->integer(\'copy_count\')->default(0);
            $table->boolean(\'is_published\')->default(false);
            $table->uuid(\'created_by\')->nullable();
            
            $table->foreign(\'category_id\')->references(\'id\')->on(\'kategori\')->onDelete(\'set null\');
            $table->foreign(\'region_id\')->references(\'id\')->on(\'wilayah\')->onDelete(\'set null\');
            $table->foreign(\'created_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 31. hari_templat_rute
        Schema::create(\'hari_templat_rute\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'templat_rute_id\');
            $table->integer(\'day_number\');
            $table->text(\'note\')->nullable();
            
            $table->foreign(\'templat_rute_id\')->references(\'id\')->on(\'templat_rute\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 32. item_templat_rute
        Schema::create(\'item_templat_rute\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'hari_templat_rute_id\');
            $table->uuid(\'katalog_id\');
            $table->integer(\'sort_order\')->default(0);
            $table->time(\'start_time\')->nullable();
            $table->integer(\'duration_min\')->nullable();
            $table->text(\'note\')->nullable();
            
            $table->foreign(\'hari_templat_rute_id\')->references(\'id\')->on(\'hari_templat_rute\')->onDelete(\'cascade\');
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 33. perjalanan
        Schema::create(\'perjalanan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'owner_user_id\')->constrained(\'users\')->onDelete(\'cascade\');
            $table->string(\'title\');
            $table->string(\'source\'); // ai, manual
            $table->uuid(\'forked_from_template_id\')->nullable();
            $table->uuid(\'region_id\')->nullable();
            $table->date(\'start_date\')->nullable();
            $table->integer(\'days_count\')->nullable();
            $table->bigInteger(\'budget\')->nullable();
            $table->integer(\'copy_count\')->default(0);
            $table->json(\'ai_preferences\')->nullable();
            
            $table->foreign(\'forked_from_template_id\')->references(\'id\')->on(\'templat_rute\')->onDelete(\'set null\');
            $table->foreign(\'region_id\')->references(\'id\')->on(\'wilayah\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 34. hari_perjalanan
        Schema::create(\'hari_perjalanan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'perjalanan_id\');
            $table->integer(\'day_number\');
            $table->text(\'note\')->nullable();
            
            $table->foreign(\'perjalanan_id\')->references(\'id\')->on(\'perjalanan\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 35. item_perjalanan
        Schema::create(\'item_perjalanan\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'hari_perjalanan_id\');
            $table->uuid(\'katalog_id\');
            $table->integer(\'sort_order\')->default(0);
            $table->time(\'start_time\')->nullable();
            $table->integer(\'duration_min\')->nullable();
            $table->text(\'note\')->nullable();
            
            $table->foreign(\'hari_perjalanan_id\')->references(\'id\')->on(\'hari_perjalanan\')->onDelete(\'cascade\');
            $table->foreign(\'katalog_id\')->references(\'id\')->on(\'katalog\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 36. log_lalu_lintas_guci
        Schema::create(\'log_lalu_lintas_guci\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'segment_name\');
            $table->string(\'status\')->default(\'lancar\');
            $table->integer(\'temperature_celsius\')->nullable();
            $table->string(\'weather_condition\')->nullable();
            $table->text(\'note\')->nullable();
            $table->uuid(\'updated_by\')->nullable();
            
            $table->foreign(\'updated_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 37. laporan_konten
        Schema::create(\'laporan_konten\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'reporter_id\')->nullable()->constrained(\'users\')->onDelete(\'set null\');
            $table->string(\'target_type\');
            $table->uuid(\'target_id\');
            $table->text(\'reason\')->nullable();
            $table->string(\'status\')->default(\'open\');
            $table->uuid(\'handled_by\')->nullable();
            
            $table->foreign(\'handled_by\')->references(\'id\')->on(\'admin_users\')->onDelete(\'set null\');
            $table->timestamps();
        });

        // 38. aksi_moderasi
        Schema::create(\'aksi_moderasi\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->uuid(\'admin_id\');
            $table->string(\'target_type\');
            $table->uuid(\'target_id\');
            $table->string(\'action\');
            $table->text(\'reason\')->nullable();
            
            $table->foreign(\'admin_id\')->references(\'id\')->on(\'admin_users\')->onDelete(\'cascade\');
            $table->timestamps();
        });

        // 39. log_audit
        Schema::create(\'log_audit\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'actor_type\'); // admin, mitra, system
            $table->uuid(\'actor_id\')->nullable();
            $table->string(\'action\');
            $table->string(\'entity_type\');
            $table->uuid(\'entity_id\')->nullable();
            $table->json(\'before\')->nullable();
            $table->json(\'after\')->nullable();
            
            $table->index([\'entity_type\', \'entity_id\']);
            $table->timestamps();
        });

        // 40. notifikasi
        Schema::create(\'notifikasi\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->string(\'recipient_type\'); // user, mitra, admin
            $table->uuid(\'recipient_id\');
            $table->string(\'type\');
            $table->json(\'payload\')->nullable();
            $table->timestamp(\'read_at\')->nullable();
            $table->timestamps();
        });

        // 41. permintaan_ai_planner
        Schema::create(\'permintaan_ai_planner\', function (Blueprint $table) {
            $table->uuid(\'id\')->primary();
            $table->foreignId(\'user_id\')->nullable()->constrained(\'users\')->onDelete(\'set null\');
            $table->json(\'preferences\')->nullable();
            $table->uuid(\'result_trip_id\')->nullable();
            $table->integer(\'tokens_used\')->nullable();
            $table->bigInteger(\'cost\')->nullable();
            
            $table->foreign(\'result_trip_id\')->references(\'id\')->on(\'perjalanan\')->onDelete(\'set null\');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        // Drop all tables in reverse order
        Schema::dropIfExists(\'permintaan_ai_planner\');
        Schema::dropIfExists(\'notifikasi\');
        Schema::dropIfExists(\'log_audit\');
        Schema::dropIfExists(\'aksi_moderasi\');
        Schema::dropIfExists(\'laporan_konten\');
        Schema::dropIfExists(\'log_lalu_lintas_guci\');
        Schema::dropIfExists(\'item_perjalanan\');
        Schema::dropIfExists(\'hari_perjalanan\');
        Schema::dropIfExists(\'perjalanan\');
        Schema::dropIfExists(\'item_templat_rute\');
        Schema::dropIfExists(\'hari_templat_rute\');
        Schema::dropIfExists(\'templat_rute\');
        Schema::dropIfExists(\'penggunaan_voucer\');
        Schema::dropIfExists(\'favorit\');
        Schema::dropIfExists(\'ulasan\');
        Schema::dropIfExists(\'pengaturan_platform\');
        Schema::dropIfExists(\'aturan_komisi\');
        Schema::dropIfExists(\'entri_buku_besar\');
        Schema::dropIfExists(\'klaim_penarikan\');
        Schema::dropIfExists(\'saldo_mitra\');
        Schema::dropIfExists(\'tiket\');
        Schema::dropIfExists(\'pembayaran\');
        Schema::dropIfExists(\'item_pesanan\');
        Schema::dropIfExists(\'pesanan\');
        Schema::dropIfExists(\'voucer\');
        Schema::dropIfExists(\'ketersediaan\');
        Schema::dropIfExists(\'varian_produk\');
        Schema::dropIfExists(\'detail_produk\');
        Schema::dropIfExists(\'unit_kendaraan\');
        Schema::dropIfExists(\'detail_kendaraan\');
        Schema::dropIfExists(\'tipe_tiket_event\');
        Schema::dropIfExists(\'detail_event\');
        Schema::dropIfExists(\'tipe_kamar\');
        Schema::dropIfExists(\'detail_penginapan\');
        Schema::dropIfExists(\'item_menu\');
        Schema::dropIfExists(\'detail_kuliner\');
        Schema::dropIfExists(\'detail_wisata\');
        Schema::dropIfExists(\'fasilitas_katalog\');
        Schema::dropIfExists(\'media_katalog\');
        Schema::dropIfExists(\'katalog\');
        Schema::dropIfExists(\'kategori\');
        Schema::dropIfExists(\'rekening_bank\');
        Schema::dropIfExists(\'mitra_users\');
        Schema::dropIfExists(\'fitur_mitra\');
        Schema::dropIfExists(\'mitra\');
        Schema::dropIfExists(\'fasilitas\');
        Schema::dropIfExists(\'wilayah\');
        Schema::dropIfExists(\'admin_users\');
    }
};
';

file_put_contents(__DIR__.'/database/migrations/2026_07_29_000000_create_jelajah_tegal_tables.php', $migrationContent);

// Models generator
$models = [
    'AdminUser' => 'admin_users',
    'Wilayah' => 'wilayah',
    'Fasilitas' => 'fasilitas',
    'Mitra' => 'mitra',
    'FiturMitra' => 'fitur_mitra',
    'MitraUser' => 'mitra_users',
    'RekeningBank' => 'rekening_bank',
    'Kategori' => 'kategori',
    'Katalog' => 'katalog',
    'MediaKatalog' => 'media_katalog',
    'DetailWisata' => 'detail_wisata',
    'DetailKuliner' => 'detail_kuliner',
    'ItemMenu' => 'item_menu',
    'DetailPenginapan' => 'detail_penginapan',
    'TipeKamar' => 'tipe_kamar',
    'DetailEvent' => 'detail_event',
    'TipeTiketEvent' => 'tipe_tiket_event',
    'DetailKendaraan' => 'detail_kendaraan',
    'UnitKendaraan' => 'unit_kendaraan',
    'DetailProduk' => 'detail_produk',
    'VarianProduk' => 'varian_produk',
    'Ketersediaan' => 'ketersediaan',
    'Voucer' => 'voucer',
    'Pesanan' => 'pesanan',
    'ItemPesanan' => 'item_pesanan',
    'Pembayaran' => 'pembayaran',
    'Tiket' => 'tiket',
    'SaldoMitra' => 'saldo_mitra',
    'KlaimPenarikan' => 'klaim_penarikan',
    'EntriBukuBesar' => 'entri_buku_besar',
    'AturanKomisi' => 'aturan_komisi',
    'PengaturanPlatform' => 'pengaturan_platform',
    'Ulasan' => 'ulasan',
    'Favorit' => 'favorit',
    'PenggunaanVoucer' => 'penggunaan_voucer',
    'TemplatRute' => 'templat_rute',
    'HariTemplatRute' => 'hari_templat_rute',
    'ItemTemplatRute' => 'item_templat_rute',
    'Perjalanan' => 'perjalanan',
    'HariPerjalanan' => 'hari_perjalanan',
    'ItemPerjalanan' => 'item_perjalanan',
    'LogLaluLintasGuci' => 'log_lalu_lintas_guci',
    'LaporanKonten' => 'laporan_konten',
    'AksiModerasi' => 'aksi_moderasi',
    'LogAudit' => 'log_audit',
    'Notifikasi' => 'notifikasi',
    'PermintaanAiPlanner' => 'permintaan_ai_planner'
];

foreach ($models as $modelName => $tableName) {
    $primaryKey = "protected \$primaryKey = 'id';";
    $keyType = "protected \$keyType = 'string';";
    $incrementing = "public \$incrementing = false;";
    
    if (in_array($tableName, ['saldo_mitra', 'detail_wisata', 'detail_kuliner', 'detail_penginapan', 'detail_event', 'detail_kendaraan', 'detail_produk', 'pengaturan_platform'])) {
        if ($tableName === 'pengaturan_platform') {
            $primaryKey = "protected \$primaryKey = 'key';";
        } elseif ($tableName === 'saldo_mitra') {
            $primaryKey = "protected \$primaryKey = 'mitra_id';";
        } else {
            $primaryKey = "protected \$primaryKey = 'katalog_id';";
        }
    }
    
    if ($tableName === 'favorit') {
        $primaryKey = "// composite primary key\n    protected \$primaryKey = ['user_id', 'katalog_id'];";
    }

    $modelContent = "<?php\n\nnamespace App\Models;\n\nuse Illuminate\Database\Eloquent\Factories\HasFactory;\nuse Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\Concerns\HasUuids;\n\nclass $modelName extends Model\n{\n    use HasFactory, HasUuids;\n\n    protected \$table = '$tableName';\n    $primaryKey\n    $keyType\n    $incrementing\n\n    protected \$guarded = [];\n}\n";
    
    file_put_contents(__DIR__.'/app/Models/'.$modelName.'.php', $modelContent);
}

echo "Migrations and Models generated successfully.\n";

?>
