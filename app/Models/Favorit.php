<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Favorit extends Model
{
    use HasFactory, HasUuids;

    protected $table = 'favorit';
    // composite primary key
    protected $primaryKey = ['user_id', 'katalog_id'];
    protected $keyType = 'string';
    public $incrementing = false;

    protected $guarded = [];
}
