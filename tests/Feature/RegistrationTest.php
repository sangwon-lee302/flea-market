<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_shows_form_fields(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertSeeInOrder(['会員登録', 'ユーザー名', 'メールアドレス', 'パスワード', '確認用パスワード', '登録する', 'ログインはこちら']);
        $response->assertSee('href="'.route('login').'"', false);
    }

    public function test_registration_screen_header_shows_only_logo(): void
    {
        $this->get('/register')->assertDontSee('<nav', false);
    }

    public function test_user_can_register_and_is_redirected_to_email_verification_notice(): void
    {
        $response = $this->post('/register', $this->validInput());

        $response->assertRedirect('/email/verify');
        $this->assertAuthenticated();

        $user = User::query()->sole();
        $this->assertSame('テストユーザー', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertTrue(Hash::check('password', $user->password));
    }

    public function test_user_can_register_with_values_at_the_limits(): void
    {
        $response = $this->post('/register', $this->validInput([
            'name' => str_repeat('あ', 255),
            'password' => '12345678',
            'password_confirmation' => '12345678',
        ]));

        $response->assertRedirect('/email/verify');
        $this->assertAuthenticated();
    }

    /**
     * @param  array<string, string>  $overrides
     */
    #[DataProvider('invalidInputProvider')]
    public function test_registration_fails_with_error_message_for_invalid_input(array $overrides, string $field, string $message): void
    {
        // 重複のケースで使う登録済みのユーザー。他のケースには影響しない
        User::factory()->create(['email' => 'registered@example.com']);

        $response = $this->from('/register')->post('/register', $this->validInput($overrides));

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors([$field => $message]);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
    }

    /**
     * @return array<string, array{array<string, string>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            'name is empty' => [['name' => ''], 'name', 'ユーザー名を入力してください'],
            'name is too long' => [['name' => str_repeat('あ', 256)], 'name', 'ユーザー名は255文字以内で入力してください'],
            'email is empty' => [['email' => ''], 'email', 'メールアドレスを入力してください'],
            'email is not an email address' => [['email' => 'test.example.com'], 'email', 'メールアドレスはメール形式で入力してください'],
            'email is too long' => [['email' => str_repeat('a', 244).'@example.com'], 'email', 'メールアドレスは255文字以内で入力してください'],
            'email is already registered' => [['email' => 'registered@example.com'], 'email', 'このメールアドレスは既に登録されています'],
            'email differs only in case from registered one' => [['email' => 'Registered@Example.com'], 'email', 'このメールアドレスは既に登録されています'],
            'password is empty' => [['password' => '', 'password_confirmation' => ''], 'password', 'パスワードを入力してください'],
            'password is too short' => [['password' => '1234567', 'password_confirmation' => '1234567'], 'password', 'パスワードは8文字以上で入力してください'],
            'confirmation does not match' => [['password_confirmation' => 'different'], 'password_confirmation', 'パスワードと一致しません'],
            'confirmation is empty' => [['password_confirmation' => ''], 'password_confirmation', 'パスワードと一致しません'],
        ];
    }

    public function test_registration_fails_when_confirmation_field_is_missing(): void
    {
        $input = $this->validInput();
        unset($input['password_confirmation']);

        $response = $this->from('/register')->post('/register', $input);

        $response->assertSessionHasErrors(['password_confirmation' => '確認用パスワードを送信してください']);
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_registration_screen_shows_errors_and_keeps_input_except_passwords(): void
    {
        $response = $this->from('/register')->followingRedirects()->post('/register', [
            'name' => '',
            'email' => 'test@example.com',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ]);

        $response->assertSee('ユーザー名を入力してください');
        $response->assertSee('value="test@example.com"', false);
        $response->assertDontSee('secret-password');
    }

    public function test_top_page_is_available(): void
    {
        $this->get('/')->assertOk();
    }

    /**
     * @param  array<string, string>  $overrides
     * @return array<string, string>
     */
    private function validInput(array $overrides = []): array
    {
        return [
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            ...$overrides,
        ];
    }
}
