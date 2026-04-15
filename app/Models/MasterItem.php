<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MasterItem extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = [
        'kode',
        'id_category',
        'nama',
        'photo',
        'harga_beli',
        'laba',
        'supplier',
        'jenis'
    ];

    protected $table = 'master_items';

    public function category()
    {
        return $this->belongsTo(CategoryItem::class, 'id_category');
    }
}
