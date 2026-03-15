<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;
    
    protected $fillable = [
        'name',
        'price',
        'qty',
        'stock'
    ];

    protected $guarded = [
        'id'
    ];

    protected $hidden = [
        'created_ad',
        'update_at',
        'deleted_at'
    ];

    protected $casts = [
        'price' => 'integer',
        'qty' => 'integer',
        'stock' => 'integer',
        'category_id' => 'integer',
        'is_active' => 'boolean',
        'created_ad' => 'datetime',
        'update_at' => 'datetime',
        'deleted_at' => 'datetime'
    ];

    protected $appends = [
        'formatted_price'
    ];

    public function getFormattedPriceAttribute(){
        return number_format($this->price, 3, ',', '.');
    }
}
