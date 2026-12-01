<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
    }

    public function test_guest_is_redirected_to_login_from_profile_screen(): void
    {
        $this->get('/mypage/profile')->assertRedirect('/login');
    }

    public function test_guest_cannot_update_profile(): void
    {
        $this->patch('/mypage/profile', $this->validInput())->assertRedirect('/login');
    }

    public function test_unverified_user_is_redirected_to_email_verification_notice_from_profile_screen(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->get('/mypage/profile')->assertRedirect('/email/verify');
    }

    public function test_unverified_user_cannot_update_profile(): void
    {
        $user = User::factory()->unverified()->create(['name' => '元の名前']);

        $response = $this->actingAs($user)->patch('/mypage/profile', $this->validInput());

        $response->assertRedirect('/email/verify');
        $this->assertSame('元の名前', $user->refresh()->name);
    }

    public function test_profile_screen_shows_form_fields_with_current_values(): void
    {
        $user = User::factory()->create([
            'name' => 'テストユーザー',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション101',
        ]);

        $response = $this->actingAs($user)->get('/mypage/profile');

        $response->assertOk();
        $response->assertSeeInOrder(['プロフィール設定', '画像を選択する', 'ユーザー名', '郵便番号', '住所', '建物名', '更新する']);
        $response->assertSee('value="テストユーザー"', false);
        $response->assertSee('value="123-4567"', false);
        $response->assertSee('value="東京都渋谷区千駄ヶ谷1-2-3"', false);
        $response->assertSee('value="千駄ヶ谷マンション101"', false);
    }

    public function test_profile_screen_shows_registered_avatar(): void
    {
        $user = User::factory()->create(['avatar' => 'avatars/current.png']);

        $response = $this->actingAs($user)->get('/mypage/profile');

        $response->assertSee('src="'.Storage::disk('public')->url('avatars/current.png').'"', false);
        $response->assertDontSee('プロフィール画像（未設定）');
    }

    public function test_profile_screen_shows_grey_circle_when_avatar_is_not_set(): void
    {
        $user = User::factory()->create(['avatar' => null]);

        $response = $this->actingAs($user)->get('/mypage/profile');

        $response->assertSee('プロフィール画像（未設定）');
    }

    public function test_profile_screen_opens_before_address_is_registered(): void
    {
        $user = User::factory()->create([
            'postal_code' => null,
            'address' => null,
            'building' => null,
        ]);

        $response = $this->actingAs($user)->get('/mypage/profile');

        $response->assertOk();
        $response->assertSeeInOrder(['郵便番号', '住所', '建物名']);
    }

    public function test_user_can_update_profile(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/mypage/profile', $this->validInput());

        $response->assertRedirect('/');
        $response->assertSessionHasNoErrors();

        $user->refresh();
        $this->assertSame('新しい名前', $user->name);
        $this->assertSame('123-4567', $user->postal_code);
        $this->assertSame('東京都渋谷区千駄ヶ谷1-2-3', $user->address);
        $this->assertSame('千駄ヶ谷マンション101', $user->building);
        $this->assertNull($user->avatar);
    }

    public function test_building_can_be_left_empty(): void
    {
        $user = User::factory()->create(['building' => '千駄ヶ谷マンション101']);

        $this->actingAs($user)->patch('/mypage/profile', $this->validInput(['building' => '']));

        $this->assertNull($user->refresh()->building);
    }

    public function test_user_can_update_profile_with_values_at_the_limits(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->patch('/mypage/profile', $this->validInput([
            'avatar' => UploadedFile::fake()->image('avatar.png')->size(5 * 1024),
            'name' => str_repeat('あ', 255),
            'address' => str_repeat('あ', 255),
            'building' => str_repeat('あ', 255),
        ]));

        $response->assertRedirect('/');
        $response->assertSessionHasNoErrors();
    }

    public function test_avatar_is_stored_on_public_disk(): void
    {
        $user = User::factory()->create(['avatar' => null]);

        $this->actingAs($user)->patch('/mypage/profile', $this->validInput([
            'avatar' => UploadedFile::fake()->image('avatar.jpg'),
        ]));

        $path = $user->refresh()->avatar;
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_old_avatar_is_deleted_when_replaced(): void
    {
        $oldPath = 'avatars/old.png';
        Storage::disk('public')->put($oldPath, 'old image');
        $user = User::factory()->create(['avatar' => $oldPath]);

        $this->actingAs($user)->patch('/mypage/profile', $this->validInput([
            'avatar' => UploadedFile::fake()->image('new.png'),
        ]));

        $newPath = $user->refresh()->avatar;
        $this->assertNotNull($newPath);
        $this->assertNotSame($oldPath, $newPath);
        Storage::disk('public')->assertExists($newPath);
        Storage::disk('public')->assertMissing($oldPath);
    }

    public function test_avatar_is_kept_when_no_new_image_is_selected(): void
    {
        $path = 'avatars/current.png';
        Storage::disk('public')->put($path, 'current image');
        $user = User::factory()->create(['avatar' => $path]);

        $this->actingAs($user)->patch('/mypage/profile', $this->validInput());

        $this->assertSame($path, $user->refresh()->avatar);
        Storage::disk('public')->assertExists($path);
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    #[DataProvider('invalidInputProvider')]
    public function test_profile_update_fails_with_error_message_for_invalid_input(array $overrides, string $field, string $message): void
    {
        $user = User::factory()->create(['name' => '元の名前']);

        $response = $this->actingAs($user)
            ->from('/mypage/profile')
            ->patch('/mypage/profile', $this->validInput($overrides));

        $response->assertRedirect('/mypage/profile');
        $response->assertSessionHasErrors([$field => $message]);
        $this->assertSame('元の名前', $user->refresh()->name);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string}>
     */
    public static function invalidInputProvider(): array
    {
        return [
            'avatar is a gif' => [['avatar' => UploadedFile::fake()->image('avatar.gif')], 'avatar', 'プロフィール画像はjpeg, png形式のファイルを選択してください'],
            'avatar is not an image' => [['avatar' => UploadedFile::fake()->create('avatar.pdf', 100, 'application/pdf')], 'avatar', 'プロフィール画像はjpeg, png形式のファイルを選択してください'],
            'avatar is too large' => [['avatar' => UploadedFile::fake()->image('avatar.png')->size(5 * 1024 + 1)], 'avatar', 'プロフィール画像は5MB以下のファイルを選択してください'],
            'name is empty' => [['name' => ''], 'name', 'ユーザー名を入力してください'],
            'name is too long' => [['name' => str_repeat('あ', 256)], 'name', 'ユーザー名は255文字以内で入力してください'],
            'postal code is empty' => [['postal_code' => ''], 'postal_code', '郵便番号を入力してください'],
            'postal code has no hyphen' => [['postal_code' => '1234567'], 'postal_code', '郵便番号は「123-4567」の形式で入力してください'],
            'postal code has wrong digit count' => [['postal_code' => '1234-567'], 'postal_code', '郵便番号は「123-4567」の形式で入力してください'],
            'postal code has full-width digits' => [['postal_code' => '１２３-４５６７'], 'postal_code', '郵便番号は「123-4567」の形式で入力してください'],
            'postal code has trailing characters' => [['postal_code' => '123-45678'], 'postal_code', '郵便番号は「123-4567」の形式で入力してください'],
            'address is empty' => [['address' => ''], 'address', '住所を入力してください'],
            'address is too long' => [['address' => str_repeat('あ', 256)], 'address', '住所は255文字以内で入力してください'],
            'building is too long' => [['building' => str_repeat('あ', 256)], 'building', '建物名は255文字以内で入力してください'],
        ];
    }

    public function test_avatar_format_is_judged_by_content_not_by_file_name(): void
    {
        $user = User::factory()->create();
        // UploadedFile::fake() のファイルは形式をファイル名から判定するので、
        // 実際のファイルに gif の中身を書き、名前だけ png にしたものを送る
        $path = tempnam(sys_get_temp_dir(), 'avatar');
        $this->assertNotFalse($path);
        $this->beforeApplicationDestroyed(fn () => unlink($path));
        file_put_contents($path, UploadedFile::fake()->image('avatar.gif')->getContent());
        $gifNamedPng = new UploadedFile($path, 'avatar.png', 'image/png', null, true);

        $response = $this->actingAs($user)
            ->from('/mypage/profile')
            ->patch('/mypage/profile', $this->validInput(['avatar' => $gifNamedPng]));

        $response->assertSessionHasErrors(['avatar' => 'プロフィール画像はjpeg, png形式のファイルを選択してください']);
        $this->assertEmpty(Storage::disk('public')->allFiles());
    }

    public function test_profile_update_fails_when_avatar_upload_failed(): void
    {
        $user = User::factory()->create();
        // php.ini の upload_max_filesize を超えたときなど、アップロード自体に失敗したファイル
        $failedUpload = new UploadedFile(
            UploadedFile::fake()->image('avatar.png')->getPathname(),
            'avatar.png',
            'image/png',
            UPLOAD_ERR_INI_SIZE,
            true,
        );

        $response = $this->actingAs($user)
            ->from('/mypage/profile')
            ->patch('/mypage/profile', $this->validInput(['avatar' => $failedUpload]));

        $response->assertSessionHasErrors(['avatar' => 'プロフィール画像のアップロードに失敗しました']);
    }

    public function test_profile_screen_shows_errors_and_keeps_input(): void
    {
        $user = User::factory()->create(['name' => '元の名前']);

        $response = $this->actingAs($user)
            ->from('/mypage/profile')
            ->followingRedirects()
            ->patch('/mypage/profile', $this->validInput([
                'name' => '入力した名前',
                'postal_code' => '1234567',
            ]));

        $response->assertSee('郵便番号は「123-4567」の形式で入力してください');
        $response->assertSee('value="入力した名前"', false);
        $response->assertSee('value="1234567"', false);
        $response->assertDontSee('value="元の名前"', false);
    }

    public function test_user_is_redirected_to_originally_requested_page_after_update(): void
    {
        Route::middleware(['web', 'auth'])->get('/members-only', fn () => 'ok');
        $user = User::factory()->create();

        $this->get('/members-only')->assertRedirect('/login');

        $response = $this->actingAs($user)->patch('/mypage/profile', $this->validInput());

        $response->assertRedirect('/members-only');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validInput(array $overrides = []): array
    {
        return [
            'name' => '新しい名前',
            'postal_code' => '123-4567',
            'address' => '東京都渋谷区千駄ヶ谷1-2-3',
            'building' => '千駄ヶ谷マンション101',
            ...$overrides,
        ];
    }
}
