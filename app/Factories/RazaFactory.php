<?php
namespace App\Factories;
use App\Contracts\IRazaFactory;
use App\Models\Razas\{Raza, Brahman, Nelore, Angus};
class RazaFactory implements IRazaFactory {
    private array $razas = [
        "brahman" => Brahman::class,
        "nelore"  => Nelore::class,
        "angus"   => Angus::class,
    ];
    public function create(string $nombreRaza): Raza {
        $clave = strtolower(trim($nombreRaza));
        if (!array_key_exists($clave, $this->razas)) {
            throw new \InvalidArgumentException("Raza $nombreRaza no registrada.");
        }
        $clase = $this->razas[$clave];
        return new $clase();
    }
}
