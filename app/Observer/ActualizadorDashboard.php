<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class ActualizadorDashboard implements IRegistroPesoObserver {
    public function onPesoRegistrado(RegistroPeso $registro): void {
        \Log::info("Dashboard actualizado: {$registro->peso_kg} kg");
    }
}
