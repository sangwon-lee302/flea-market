<?php

namespace App\Providers;

use App\Actions\Fortify\CreateNewUser;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;
use Laravel\Fortify\Contracts\LoginResponse;
use Laravel\Fortify\Contracts\RegisterResponse;
use Laravel\Fortify\Contracts\VerifyEmailResponse;
use Laravel\Fortify\Fortify;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // メール認証を挟んでも元のページへ戻れるよう、ログイン・会員登録・メール認証後の遷移を差し替える。
        // 元のページの記録は、メール認証とプロフィール設定を終えた後に戻るために使うので、
        // メール認証が済むまでは使わずに残す。遷移先の URL は config/fortify.php から読む
        $this->app->instance(LoginResponse::class, new class implements LoginResponse
        {
            /**
             * @param  Request  $request
             */
            public function toResponse($request): RedirectResponse
            {
                $user = $request->user();

                if ($user instanceof MustVerifyEmail && ! $user->hasVerifiedEmail()) {
                    return redirect()->route('verification.notice');
                }

                return redirect()->intended(Fortify::redirects('login'));
            }
        });

        $this->app->instance(RegisterResponse::class, new class implements RegisterResponse
        {
            /**
             * @param  Request  $request
             */
            public function toResponse($request): RedirectResponse
            {
                return redirect(Fortify::redirects('register'));
            }
        });

        $this->app->instance(VerifyEmailResponse::class, new class implements VerifyEmailResponse
        {
            /**
             * @param  Request  $request
             */
            public function toResponse($request): RedirectResponse
            {
                return redirect(Fortify::redirects('email-verification'));
            }
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);

        Fortify::registerView(fn () => view('auth.register'));
        Fortify::loginView(fn () => view('auth.login'));
        Fortify::verifyEmailView(fn () => view('auth.verify-email'));

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->string(Fortify::username())).'|'.$request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });
    }
}
