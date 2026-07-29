<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AdminUser extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'admin_users';
    protected $primaryKey = 'id';
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];


    public function user(): BelongsTo { return $this->belongsTo(User::class, 'auth_id'); }
    public function mitraDibuat(): HasMany { return $this->hasMany(Mitra::class, 'created_by'); }
    public function fiturMitraDiaktifkan(): HasMany { return $this->hasMany(FiturMitra::class, 'activated_by'); }

}
