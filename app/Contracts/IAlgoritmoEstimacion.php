<?php
namespace App\Contracts;
use App\ValueObjects\ResultadoEstimacion;
interface IAlgoritmoEstimacion {
    public function ejecutar(array $datosEntrada): ResultadoEstimacion;
}
