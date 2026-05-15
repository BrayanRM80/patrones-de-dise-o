<?php
namespace App\Models\Razas;
class Angus extends Raza {
    public function getNombre(): string { return "Angus"; }
    public function getPesoPromedioKg(): float { return 500.0; }
    public function getCaracteristicas(): array {
        return ["sin cuernos", "pelaje negro", "carne marmoleada", "crecimiento rapido"];
    }
}
