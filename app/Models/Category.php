<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    protected $table = "categories";

    protected $fillable = [
        "name",
        "description",
        "priority",
        "estado",
    ];

    protected $casts = [
        "priority" => "integer",
        "estado" => "boolean",
    ];

    /**
     * Relación: Una categoría tiene muchos teléfonos
     */
    public function phones()
    {
        return $this->hasMany(Phone::class);
    }
}
