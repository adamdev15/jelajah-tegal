<?php

function buildModel($className, $tableName, $primaryKey, $relationsCode, $isPivot = false) {
    $pkCode = "";
    if ($primaryKey === 'composite') {
        $pkCode = "protected \$primaryKey = ['user_id', 'katalog_id'];\n    public \$incrementing = false;";
    } elseif ($primaryKey === 'key') {
        $pkCode = "protected \$primaryKey = 'key';\n    protected \$keyType = 'string';\n    public \$incrementing = false;";
    } elseif ($primaryKey === 'mitra_id') {
        $pkCode = "protected \$primaryKey = 'mitra_id';\n    protected \$keyType = 'string';\n    public \$incrementing = false;";
    } elseif ($primaryKey === 'katalog_id') {
        $pkCode = "protected \$primaryKey = 'katalog_id';\n    protected \$keyType = 'string';\n    public \$incrementing = false;";
    } else {
        $pkCode = "protected \$primaryKey = 'id';\n    protected \$keyType = 'string';\n    public \$incrementing = false;";
    }

    $traits = "use HasFactory, HasUuids;";
    if ($isPivot || $primaryKey !== 'id') {
        $traits = "use HasFactory;";
    }

    return "<?php\n\nnamespace App\Models;\n\nuse Illuminate\Database\Eloquent\Factories\HasFactory;\nuse Illuminate\Database\Eloquent\Model;\nuse Illuminate\Database\Eloquent\Concerns\HasUuids;\nuse Illuminate\Database\Eloquent\Relations\*\;\n\nclass $className extends Model\n{\n    $traits\n\n    protected \$table = '$tableName';\n    $pkCode\n\n    protected \$guarded = [];\n\n$relationsCode\n}\n";
}

$models = [
    'AdminUser' => [
        'table' => 'admin_users',
        'pk' => 'id',
        'rel' => "
    public function user(): BelongsTo { return \$this->belongsTo(User::class, 'auth_id'); }
    public function mitraDibuat(): HasMany { return \$this->hasMany(Mitra::class, 'created_by'); }
    public function fiturMitraDiaktifkan(): HasMany { return \$this->hasMany(FiturMitra::class, 'activated_by'); }
"
    ],
    'Wilayah' => [
        'table' => 'wilayah',
        'pk' => 'id',
        'rel' => "
    public function parent(): BelongsTo { return \$this->belongsTo(Wilayah::class, 'parent_id'); }
    public function children(): HasMany { return \$this->hasMany(Wilayah::class, 'parent_id'); }
    public function mitra(): HasMany { return \$this->hasMany(Mitra::class, 'region_id'); }
    public function katalog(): HasMany { return \$this->hasMany(Katalog::class, 'region_id'); }
"
    ],
    'Fasilitas' => [
        'table' => 'fasilitas',
        'pk' => 'id',
        'rel' => "
    public function katalog(): BelongsToMany { return \$this->belongsToMany(Katalog::class, 'fasilitas_katalog', 'fasilitas_id', 'katalog_id'); }
"
    ],
    'Mitra' => [
        'table' => 'mitra',
        'pk' => 'id',
        'rel' => "
    public function createdBy(): BelongsTo { return \$this->belongsTo(AdminUser::class, 'created_by'); }
    public function wilayah(): BelongsTo { return \$this->belongsTo(Wilayah::class, 'region_id'); }
    public function fitur(): HasMany { return \$this->hasMany(FiturMitra::class); }
    public function pengguna(): HasMany { return \$this->hasMany(MitraUser::class); }
    public function rekeningBank(): HasMany { return \$this->hasMany(RekeningBank::class); }
    public function katalog(): HasMany { return \$this->hasMany(Katalog::class); }
    public function saldo(): HasOne { return \$this->hasOne(SaldoMitra::class, 'mitra_id'); }
    public function pesanan(): HasMany { return \$this->hasMany(Pesanan::class); }
"
    ],
    'FiturMitra' => [
        'table' => 'fitur_mitra',
        'pk' => 'id',
        'rel' => "
    public function mitra(): BelongsTo { return \$this->belongsTo(Mitra::class); }
    public function activatedBy(): BelongsTo { return \$this->belongsTo(AdminUser::class, 'activated_by'); }
"
    ],
    'MitraUser' => [
        'table' => 'mitra_users',
        'pk' => 'id',
        'rel' => "
    public function mitra(): BelongsTo { return \$this->belongsTo(Mitra::class); }
    public function user(): BelongsTo { return \$this->belongsTo(User::class); }
"
    ],
    'RekeningBank' => [
        'table' => 'rekening_bank',
        'pk' => 'id',
        'rel' => "
    public function mitra(): BelongsTo { return \$this->belongsTo(Mitra::class); }
"
    ],
    'Kategori' => [
        'table' => 'kategori',
        'pk' => 'id',
        'rel' => "
    public function parent(): BelongsTo { return \$this->belongsTo(Kategori::class, 'parent_id'); }
    public function children(): HasMany { return \$this->hasMany(Kategori::class, 'parent_id'); }
    public function katalog(): HasMany { return \$this->hasMany(Katalog::class); }
"
    ],
    'Katalog' => [
        'table' => 'katalog',
        'pk' => 'id',
        'rel' => "
    public function mitra(): BelongsTo { return \$this->belongsTo(Mitra::class); }
    public function kategori(): BelongsTo { return \$this->belongsTo(Kategori::class, 'category_id'); }
    public function wilayah(): BelongsTo { return \$this->belongsTo(Wilayah::class, 'region_id'); }
    public function media(): HasMany { return \$this->hasMany(MediaKatalog::class); }
    public function fasilitas(): BelongsToMany { return \$this->belongsToMany(Fasilitas::class, 'fasilitas_katalog', 'katalog_id', 'fasilitas_id'); }
    
    public function detailWisata(): HasOne { return \$this->hasOne(DetailWisata::class, 'katalog_id'); }
    public function detailKuliner(): HasOne { return \$this->hasOne(DetailKuliner::class, 'katalog_id'); }
    public function detailPenginapan(): HasOne { return \$this->hasOne(DetailPenginapan::class, 'katalog_id'); }
    public function detailEvent(): HasOne { return \$this->hasOne(DetailEvent::class, 'katalog_id'); }
    public function detailKendaraan(): HasOne { return \$this->hasOne(DetailKendaraan::class, 'katalog_id'); }
    public function detailProduk(): HasOne { return \$this->hasOne(DetailProduk::class, 'katalog_id'); }

    public function ulasan(): HasMany { return \$this->hasMany(Ulasan::class); }
"
    ],
    'MediaKatalog' => ['table'=>'media_katalog', 'pk'=>'id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class); }\n"],
    'DetailWisata' => ['table'=>'detail_wisata', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'DetailKuliner' => ['table'=>'detail_kuliner', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'DetailPenginapan' => ['table'=>'detail_penginapan', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'DetailEvent' => ['table'=>'detail_event', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'DetailKendaraan' => ['table'=>'detail_kendaraan', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'DetailProduk' => ['table'=>'detail_produk', 'pk'=>'katalog_id', 'rel'=>"    public function katalog(): BelongsTo { return \$this->belongsTo(Katalog::class, 'katalog_id'); }\n"],
    'Pesanan' => ['table'=>'pesanan', 'pk'=>'id', 'rel'=>"
    public function user(): BelongsTo { return \$this->belongsTo(User::class); }
    public function mitra(): BelongsTo { return \$this->belongsTo(Mitra::class); }
    public function itemPesanan(): HasMany { return \$this->hasMany(ItemPesanan::class); }
    public function pembayaran(): HasOne { return \$this->hasOne(Pembayaran::class); }
"]
];

foreach ($models as $name => $cfg) {
    $code = buildModel($name, $cfg['table'], $cfg['pk'], $cfg['rel']);
    file_put_contents(__DIR__.'/app/Models/'.$name.'.php', $code);
}

echo "Model relations updated.\n";
?>
