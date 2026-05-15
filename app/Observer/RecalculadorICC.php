<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class RecalculadorICC implements IRegistroPesoObserver {
    public function onPesoRegistrado(RegistroPeso $registro): void {
        $icc = round($registro->peso_kg / 100, 2);
        \Log::info("ICC recalculado animal #{$registro->animal_id}: {$icc}");
    }
}
