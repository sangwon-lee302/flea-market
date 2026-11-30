<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // N+1 や保存漏れに開発中に気づけるよう、本番以外では Eloquent を厳格モードにする
        Model::shouldBeStrict(! $this->app->isProduction());

        // 日付の計算で元のインスタンスが書き換わらないよう immutable にする
        Date::use(CarbonImmutable::class);
    }
}
