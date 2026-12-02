<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class EmailVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Notification::fake();
    }

    public function test_verification_email_is_sent_on_registration(): void
    {
        $this->post('/register', $this->registrationInput());

        $user = User::query()->sole();
        $this->assertFalse($user->hasVerifiedEmail());
        Notification::assertSentTo($user, VerifyEmail::class);
    }

    public function test_verification_email_is_written_in_japanese(): void
    {
        $user = User::factory()->unverified()->create();

        $mail = $this->verificationMail(new VerifyEmail, $user);

        $this->assertSame('メールアドレスの確認', $mail->subject);
        $this->assertSame('メールアドレスを認証する', $mail->actionText);
        $this->assertStringContainsString('こんにちは', (string) $mail->render());
    }

    public function test_verification_notice_shows_message_and_links(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)->get('/email/verify');

        $response->assertOk();
        $response->assertSeeInOrder(['メール認証を完了してください', '認証はこちらから', '認証メールを再送する']);
        $response->assertSee('href="http://localhost:8025"', false);
        $response->assertSee('action="'.route('verification.send').'"', false);
        $response->assertDontSee('認証メールを再送信しました');
    }

    public function test_verification_notice_header_shows_only_logo(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/email/verify')->assertDontSee('<nav', false);
    }

    public function test_user_can_resend_verification_email(): void
    {
        $user = User::factory()->unverified()->create();

        $response = $this->actingAs($user)
            ->from('/email/verify')
            ->followingRedirects()
            ->post('/email/verification-notification');

        $response->assertSee('認証メールを再送信しました');
        Notification::assertSentToTimes($user, VerifyEmail::class, 1);
    }

    public function test_unverified_user_is_redirected_to_verification_notice_from_page_requiring_verification(): void
    {
        Route::middleware(['web', 'auth', 'verified'])->get('/members-only', fn () => 'ok');
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/members-only')->assertRedirect('/email/verify');
    }

    public function test_user_is_redirected_to_profile_screen_after_verifying_email(): void
    {
        $this->post('/register', $this->registrationInput());
        $user = User::query()->sole();

        $response = $this->get($this->verificationUrl($user));

        $response->assertRedirect('/mypage/profile');
        $this->assertTrue($user->refresh()->hasVerifiedEmail());
    }

    public function test_user_returns_to_originally_requested_page_after_registration_verification_and_profile_setup(): void
    {
        Route::middleware(['web', 'auth', 'verified'])->get('/members-only', fn () => 'ok');

        $this->get('/members-only')->assertRedirect('/login');
        $this->post('/register', $this->registrationInput())->assertRedirect('/email/verify');
        $user = User::query()->sole();
        $this->get($this->verificationUrl($user))->assertRedirect('/mypage/profile');
        $response = $this->patch('/mypage/profile', $this->profileInput());

        $response->assertRedirect('/members-only');
    }

    public function test_unverified_user_returns_to_originally_requested_page_after_login_verification_and_profile_setup(): void
    {
        Route::middleware(['web', 'auth', 'verified'])->get('/members-only', fn () => 'ok');
        $user = User::factory()->unverified()->create(['email' => 'test@example.com']);

        $this->get('/members-only')->assertRedirect('/login');
        $this->post('/login', ['email' => 'test@example.com', 'password' => 'password'])->assertRedirect('/email/verify');
        $this->post('/email/verification-notification');
        $this->get($this->verificationUrl($user))->assertRedirect('/mypage/profile');
        $response = $this->patch('/mypage/profile', $this->profileInput());

        $response->assertRedirect('/members-only');
    }

    /**
     * 最後に送られた認証メールのリンク先を返す
     */
    private function verificationUrl(User $user): string
    {
        $notification = Notification::sent($user, VerifyEmail::class)->last();
        $this->assertInstanceOf(VerifyEmail::class, $notification);

        $url = $this->verificationMail($notification, $user)->actionUrl;
        $this->assertIsString($url);

        return $url;
    }

    private function verificationMail(VerifyEmail $notification, User $user): MailMessage
    {
        // toMail() は Mailable も返しうる型なので、MailMessage であることを確かめてから使う
        $mail = $notification->toMail($user);
        $this->assertInstanceOf(MailMessage::class, $mail);

        return $mail;
    }

    /**
     * @return array<string, string>
     */
    private function registrationInput(): array
    {
        return [
            'name' => 'テストユーザー',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];
    }

    /**
     * @return array<string, string>
     */
    private function profileInput(): array
    {
        return [
            'name' => 'テストユーザー',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '',
        ];
    }
}
