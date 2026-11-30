<?php

namespace Tests\Feature;

use App\Providers\AppServiceProvider;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Tests\TestCase;

class AppServiceProviderTest extends TestCase
{
    public function test_models_are_strict_outside_production(): void
    {
        $this->assertTrue(Model::preventsLazyLoading());
        $this->assertTrue(Model::preventsSilentlyDiscardingAttributes());
        $this->assertTrue(Model::preventsAccessingMissingAttributes());
    }

    public function test_models_are_not_strict_in_production(): void
    {
        // static な設定が後続のテストに残らないよう、終了時に testing 環境の値へ戻す
        $this->beforeApplicationDestroyed(fn () => Model::shouldBeStrict());

        $this->app->detectEnvironment(fn () => 'production');
        (new AppServiceProvider($this->app))->boot();

        $this->assertFalse(Model::preventsLazyLoading());
        $this->assertFalse(Model::preventsSilentlyDiscardingAttributes());
        $this->assertFalse(Model::preventsAccessingMissingAttributes());
    }

    public function test_dates_are_immutable(): void
    {
        $this->assertInstanceOf(CarbonImmutable::class, Date::now());
        $this->assertInstanceOf(CarbonImmutable::class, now());
    }
}
