<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class NotificadorPropietario implements IRegistroPesoObserver {
    public function onPesoRegistrado(RegistroPeso $registro): void {
        \Log::info("Email: animal #{$registro->animal_id} pesa {$registro->peso_kg} kg");
    }
}
