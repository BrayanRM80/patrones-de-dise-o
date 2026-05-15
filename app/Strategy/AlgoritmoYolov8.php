<?php
namespace App\Strategy;
use App\Contracts\IAlgoritmoEstimacion;
use App\ValueObjects\ResultadoEstimacion;
class AlgoritmoYolov8 implements IAlgoritmoEstimacion {
    public function __construct(private bool $disponible = true) {}
    public function ejecutar(array $datos): ResultadoEstimacion {
        if (!$this->disponible) throw new \RuntimeException("Servicio YOLOv8 no disponible");
        $vol  = ($datos["largo_cm"] ?? 180) * ($datos["ancho_cm"] ?? 90) * ($datos["altura_cm"] ?? 130) / 10000;
        return new ResultadoEstimacion(round($vol * 0.52, 2), 94.5, "YOLOv8");
    }
}
