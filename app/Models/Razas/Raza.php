<?php
namespace App\Models\Razas;
abstract class Raza {
    abstract public function getNombre(): string;
    abstract public function getPesoPromedioKg(): float;
    abstract public function getCaracteristicas(): array;
    public function __toString(): string {
        return sprintf("Raza: %s | Peso: %.1f kg | Caracteristicas: %s",
            $this->getNombre(), $this->getPesoPromedioKg(),
            implode(", ", $this->getCaracteristicas()));
    }
}
