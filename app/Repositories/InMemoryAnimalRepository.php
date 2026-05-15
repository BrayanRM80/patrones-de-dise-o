<?php
namespace App\Repositories;
use App\Contracts\IAnimalRepository;
use App\Models\Animal;
class InMemoryAnimalRepository implements IAnimalRepository {
    private array $store = [];
    private int $nextId = 1;
    public function findByArete(string $arete): ?Animal {
        foreach ($this->store as $a) { if ($a->arete === $arete) return $a; }
        return null;
    }
    public function findAllByRancho(int $ranchoId): array {
        return array_values(array_filter($this->store, fn($a) => $a->rancho_id === $ranchoId));
    }
    public function save(Animal $animal): void {
        if (!$animal->id) $animal->id = $this->nextId++;
        $this->store[$animal->id] = $animal;
    }
    public function delete(int $id): void { unset($this->store[$id]); }
}
