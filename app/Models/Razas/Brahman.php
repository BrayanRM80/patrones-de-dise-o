<?php
namespace App\Models\Razas;
class Brahman extends Raza {
    public function getNombre(): string { return "Brahman"; }
    public function getPesoPromedioKg(): float { return 450.0; }
    public function getCaracteristicas(): array {
        return ["resistente al calor", "piel suelta", "joroba prominente", "orejas caidas"];
    }
}
