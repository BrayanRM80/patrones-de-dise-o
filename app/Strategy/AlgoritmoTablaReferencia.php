<?php
namespace App\Strategy;
use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;
class AlgoritmoTablaReferencia implements IAlgoritmoEstimacion {
    private array $tabla = [
        "brahman" => [[100,130,280],[130,150,380],[150,180,480]],
        "nelore"  => [[100,130,260],[130,150,360],[150,180,460]],
        "angus"   => [[100,130,300],[130,150,420],[150,180,520]],
    ];
    public function ejecutar(array $datos): ResultadoEstimacion {
        $altura = $datos["altura_cm"] ?? 130;
        $filas  = $this->tabla[strtolower($datos["raza"] ?? "brahman")] ?? $this->tabla["brahman"];
        $peso   = 350;
        foreach ($filas as [$min, $max, $p]) { if ($altura >= $min && $altura < $max) { $peso = $p; break; } }
        return new ResultadoEstimacion((float)$peso, 65.0, "Tabla de Referencia");
    }
}
