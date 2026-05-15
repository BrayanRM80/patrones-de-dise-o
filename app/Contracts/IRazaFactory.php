<?php
namespace App\Contracts;
use App\Models\Razas\Raza;
interface IRazaFactory {
    public function create(string $nombreRaza): Raza;
}
