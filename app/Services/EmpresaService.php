<?php

namespace App\Services;

use App\Models\Empresa;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class EmpresaService
{
    public function getAllEmpresas(): Collection
    {
        return Empresa::all();
    }

    public function createEmpresa(array $data): Empresa
    {
        return Empresa::create($data);
    }

    public function findByNit(string $nit): Empresa
    {
        $empresa = Empresa::where('nit', $nit)->first();
        
        if (!$empresa) {
            throw new ModelNotFoundException('Empresa no encontrada');
        }
        
        return $empresa;
    }

    public function updateEmpresa(string $nit, array $data): Empresa
    {
        $empresa = $this->findByNit($nit);
        $empresa->update($data);
        
        return $empresa->fresh();
    }

    public function deleteInactiveEmpresas(): int
    {
        return Empresa::where('estado', 'Inactivo')->delete();
    }

    public function nitExists(string $nit, ?int $excludeId = null): bool
    {
        $query = Empresa::where('nit', $nit);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }
        
        return $query->exists();
    }
}
