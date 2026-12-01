<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_shows_form_fields_and_link_to_registration(): void
    {
        $response = $this->get('/login');

        $response->assertOk();
        $response->assertSeeInOrder(['ログイン', 'メールアドレス', 'パスワード', 'ログインする', '会員登録はこちら']);
        $response->assertSee('href="'.route('register').'"', false);
    }

    public function test_login_screen_header_shows_only_logo(): void
    {
        $this->get('/login')->assertDontSee('<nav', false);
    }

    public function test_user_can_log_in_and_is_redirected_to_top_page(): void
    {
        $user = User::factory()->create(['email' => 'test@example.com']);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_is_redirected_to_originally_requested_page_after_login(): void
    {
        Route::middleware(['web', 'auth'])->get('/members-only', fn () => 'ok');
        User::factory()->create(['email' => 'test@example.com']);

        $this->get('/members-only')->assertRedirect('/login');

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/members-only');
    }

    public function test_unverified_user_is_redirected_to_email_verification_notice_after_login(): void
    {
        $user = User::factory()->unverified()->create(['email' => 'test@example.com']);

        $response = $this->post('/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/email/verify');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * @param  array<string, string>  $input
     */
    #[DataProvider('invalidInputProvider')]
    public function test_login_fails_with_error_message_for_invalid_input(array $input, string $field, string $message): void
    {
        User::factory()->create(['email' => 'test@example.com']);

        $response = $this->from('/login')->post('/login', $input);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors([$field => $message]);
        $this->assertGuest();
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            'email is empty' => [['email' => '', 'password' => 'password'], 'email', 'メールアドレスを入力してください'],
            'password is empty' => [['email' => 'test@example.com', 'password' => ''], 'password', 'パスワードを入力してください'],
            'password is wrong' => [['email' => 'test@example.com', 'password' => 'wrong-password'], 'email', 'ログイン情報が登録されていません'],
            'email is not registered' => [['email' => 'unknown@example.com', 'password' => 'password'], 'email', 'ログイン情報が登録されていません'],
        ];
    }

    public function test_login_screen_shows_error_and_keeps_email_but_not_password(): void
    {
        $response = $this->from('/login')->followingRedirects()->post('/login', [
            'email' => 'test@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertSee('ログイン情報が登録されていません');
        $response->assertSee('value="test@example.com"', false);
        $response->assertDontSee('secret-password');
    }
}
