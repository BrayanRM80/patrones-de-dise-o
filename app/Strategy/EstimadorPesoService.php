<?php
namespace App\Strategy;
use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;
class EstimadorPesoService {
    public function __construct(private IAlgoritmoEstimacion $algoritmo) {}
    public function setAlgoritmo(IAlgoritmoEstimacion $alg): void { $this->algoritmo = $alg; }
    public function estimar(array $datos): ResultadoEstimacion {
        try {
            return $this->algoritmo->ejecutar($datos);
        } catch (\RuntimeException) {
            \Log::warning("YOLOv8 caido, usando tabla de referencia");
            return (new AlgoritmoTablaReferencia())->ejecutar($datos);
        }
    }
}
