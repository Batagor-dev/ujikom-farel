<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Aspirasi;
use Illuminate\Database\Eloquent\SoftDeletes;


class Kategori extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nama',
        'deskripsi',
    ];

    public function aspirasis()
    {
        return $this->hasMany(Aspirasi::class);
    }
}
