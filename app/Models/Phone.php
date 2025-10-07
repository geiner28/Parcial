<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Phone extends Model
{
    use HasFactory;

    protected $table = "phones";

    protected $fillable = [
        "category_id",
        "phone_brand",
        "phone_model",
        "barcode",
        "phone_price",
        "phone_display_size",
        "phone_is_smartphone",
    ];

    protected $casts = [
        "phone_price" => "double",
        "phone_display_size" => "integer", 
        "phone_is_smartphone" => "boolean",
    ];

    // Scopes para consultas específicas
    public function scopeByBrand($query, $brand)
    {
        return $query->where('phone_brand', 'LIKE', '%' . $brand . '%');
    }

    public function scopeSmartphones($query)
    {
        return $query->where('phone_is_smartphone', true);
    }

    public function scopePriceRange($query, $min, $max = null)
    {
        $query->where('phone_price', '>=', $min);
        
        if ($max !== null) {
            $query->where('phone_price', '<=', $max);
        }
        
        return $query;
    }

    /**
     * Relación: Un teléfono pertenece a una categoría
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
