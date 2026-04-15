<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CategoryItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'kode'
    ];

    protected $table = 'category_items';

    public function items()
    {
        return $this->hasMany(MasterItem::class, 'id_category');
    }
}
