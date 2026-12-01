<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileRequest;
use App\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class ProfileController extends Controller
{
    public function edit(#[CurrentUser] User $user): View
    {
        return view('profile.edit', ['user' => $user]);
    }

    public function update(ProfileRequest $request, #[CurrentUser] User $user): RedirectResponse
    {
        $user->fill([
            'name' => $request->validated('name'),
            'postal_code' => $request->validated('postal_code'),
            'address' => $request->validated('address'),
            'building' => $request->validated('building'),
        ]);

        $oldAvatar = $user->avatar;
        $avatar = $request->validated('avatar');

        if ($avatar instanceof UploadedFile) {
            $path = $avatar->store('avatars', 'public');

            if ($path === false) {
                throw new RuntimeException('プロフィール画像を保存できませんでした');
            }

            $user->avatar = $path;
        }

        $user->save();

        // 新しい画像に差し替えたら、古い画像は使われなくなるので消す
        if ($oldAvatar !== null && $oldAvatar !== $user->avatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        // 初回の流れ（会員登録 → メール認証 → プロフィール設定）で、ログインが必要な操作をきっかけに
        // 会員登録したユーザーを元のページへ戻すため、記録があればそこへ遷移する
        return redirect()->intended('/');
    }
}
