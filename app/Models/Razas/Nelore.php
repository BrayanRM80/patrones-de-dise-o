<?php
namespace App\Models\Razas;
class Nelore extends Raza {
    public function getNombre(): string { return "Nelore"; }
    public function getPesoPromedioKg(): float { return 420.0; }
    public function getCaracteristicas(): array {
        return ["cuerpo compacto", "musculatura definida", "pelaje blanco", "alta fertilidad"];
    }
}
