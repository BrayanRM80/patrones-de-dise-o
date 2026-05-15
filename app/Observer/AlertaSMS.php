<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class AlertaSMS implements IRegistroPesoObserver {
    public function onPesoRegistrado(RegistroPeso $registro): void {
        \Log::info("SMS: animal #{$registro->animal_id} registro {$registro->peso_kg} kg");
    }
}
