<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class WebhookSenasa implements IRegistroPesoObserver {
    public function onPesoRegistrado(RegistroPeso $registro): void {
        \Log::info("SENASA webhook: animal={$registro->animal_id}, peso={$registro->peso_kg}");
    }
}
