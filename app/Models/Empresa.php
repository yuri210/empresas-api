<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Empresa extends Model
{
    use HasFactory;

    protected $table = 'empresas';

    protected $fillable = [
        'nit',
        'nombre',
        'direccion',
        'telefono',
        'estado'
    ];

    protected $attributes = [
        'estado' => 'Activo'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public static function rules($id = null)
    {
        return [
            'nit' => 'required|string|max:20|unique:empresas,nit,' . $id,
            'nombre' => 'required|string|max:255',
            'direccion' => 'required|string|max:500',
            'telefono' => 'required|string|max:20',
            'estado' => 'sometimes|in:Activo,Inactivo'
        ];
    }

    public static function updateRules($id)
    {
        return [
            'nombre' => 'sometimes|required|string|max:255',
            'direccion' => 'sometimes|required|string|max:500',
            'telefono' => 'sometimes|required|string|max:20',
            'estado' => 'sometimes|in:Activo,Inactivo'
        ];
    }
}
