<?php

return [

    /*
    |--------------------------------------------------------------------------
    | バリデーションメッセージ
    |--------------------------------------------------------------------------
    |
    | 使うルールの分だけ書く。新しいルールを使うときはここに追加する。
    |
    */

    'email' => ':attributeはメール形式で入力してください',
    'max' => [
        'string' => ':attributeは:max文字以内で入力してください',
    ],
    'mimes' => ':attributeは:values形式のファイルを選択してください',
    'min' => [
        'string' => ':attributeは:min文字以上で入力してください',
    ],
    'present' => ':attributeを送信してください',
    'required' => ':attributeを入力してください',
    'same' => ':otherと一致しません',
    'string' => ':attributeは文字列で入力してください',
    'unique' => 'この:attributeは既に登録されています',
    'uploaded' => ':attributeのアップロードに失敗しました',

    // 郵便番号はプロフィール設定と配送先の変更で使うので、ここにまとめる
    'custom' => [
        'postal_code' => [
            'regex' => ':attributeは「123-4567」の形式で入力してください',
        ],
    ],

    'attributes' => [
        'name' => 'ユーザー名',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'password_confirmation' => '確認用パスワード',
        'avatar' => 'プロフィール画像',
        'postal_code' => '郵便番号',
        'address' => '住所',
        'building' => '建物名',
    ],

];
