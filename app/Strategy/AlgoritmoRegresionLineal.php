<?php
namespace App\Strategy;
use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;
class AlgoritmoRegresionLineal implements IAlgoritmoEstimacion {
    public function ejecutar(array $datos): ResultadoEstimacion {
        $peso = -120 + (1.8 * ($datos["largo_cm"] ?? 180)) + (2.1 * ($datos["altura_cm"] ?? 130));
        return new ResultadoEstimacion(max(0, round($peso, 2)), 78.0, "Regresion Lineal");
    }
}
