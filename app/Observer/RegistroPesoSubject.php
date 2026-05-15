<?php
namespace App\Observer;
use App\Contracts\IRegistroPesoObserver;
use App\Models\RegistroPeso;
class RegistroPesoSubject {
    private array $observadores = [];
    public function suscribir(IRegistroPesoObserver $obs): void { $this->observadores[] = $obs; }
    public function desuscribir(IRegistroPesoObserver $obs): void {
        $this->observadores = array_filter($this->observadores, fn($o) => $o !== $obs);
    }
    public function registrarPeso(RegistroPeso $registro): void { $this->notificar($registro); }
    private function notificar(RegistroPeso $registro): void {
        foreach ($this->observadores as $obs) { $obs->onPesoRegistrado($registro); }
    }
}
