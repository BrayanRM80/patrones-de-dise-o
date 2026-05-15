<?php
namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use App\Contracts\{IRazaFactory, IAnimalRepository, IAlgoritmoEstimacion};
use App\Factories\RazaFactory;
use App\Repositories\EloquentAnimalRepository;
use App\Strategy\AlgoritmoYolov8;
class AppServiceProvider extends ServiceProvider {
    public function register(): void {
        $this->app->singleton(IRazaFactory::class, RazaFactory::class);
        $this->app->bind(IAnimalRepository::class, EloquentAnimalRepository::class);
        $this->app->bind(IAlgoritmoEstimacion::class, AlgoritmoYolov8::class);
    }
    public function boot(): void {}
}
