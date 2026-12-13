<?php

namespace App\Services;

use App\Models\Produit;

class ProduitService
{
    public function getAll()
    {
        return Produit::all();
    }
}