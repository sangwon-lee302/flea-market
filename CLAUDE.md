# CLAUDE.md

## 開発コマンド

コマンドはすべて Sail 経由で実行する（ホストの php / npx は使わない）。

```bash
./vendor/bin/sail up -d                    # 起動
./vendor/bin/sail test                     # テスト
./vendor/bin/sail pint                     # 整形
./vendor/bin/sail bin phpstan analyse      # 静的解析（Larastan）
./vendor/bin/sail npx prettier --write .   # Blade・JS・CSS などの整形
```

## 規約

- コミットメッセージは Conventional Commits の接頭辞 + 日本語（例: `feat: 商品一覧画面を実装`）。本文も日本語
- PR の説明文は常体・体言止めで書き、`Closes #番号` の後に「変更内容」の見出しを置く（必要に応じて「補足」「テスト」なども）
- コードのコメントは日本語。フレームワークやパッケージのひな形に含まれる英語のコメントはそのまま残す
- 識別子は英語。PHPUnit のテストメソッド名も英語（例: `test_sold_items_are_labeled_as_sold`）
- テスト名は仕様書を見なくても意味が分かるように書き、仕様書の ID（US001 など）は使わない

## 作業の進め方

- 1 issue = 1 ブランチ = 1 PR。ブランチ名は `種別/kebab-case`（例: `feat/add-app-layout`）
- issue と PR には種別ラベルを 1 つ付ける（feat / fix / refactor / test / docs / ci / chore）
- 機能に属する作業の issue と PR にはその機能のマイルストーンを付ける。どの機能にも属さない横断的な作業（CLAUDE.md の見直しなど）には付けない
- issue は次に取り組むマイルストーンの分だけ作る。マイルストーンのない issue は取り組む直前に作る
- 画面を作る issue では、完了条件にレスポンシブ対応を含める
- 1 ブランチ終えたら PR を作って止まり、レビューを待つ。次のブランチは頼まれるまで始めない
- PR のマージはユーザーが行う
- レビューでの修正は修正コミットを積まず、ブランチのコミットを書き換えて force push する

## 実装方針

- 認証が必要な操作は、すべてメール認証済みであることも必須にする
- 画面は 375px〜1440px のどの幅でも崩れないようにする
    - 確認は 375px・768px・1440px に加え、CSS のブレークポイントの前後（例: 767px と 768px）で行い、確認した幅を PR の「テスト」に書く
- 次のものは導入しない: Pest、Dusk / Selenium、phpMyAdmin、Laravel Debugbar、Laravel Telescope、ide-helper、Vitest、husky、@prettier/plugin-php

## テスト

- テストは Feature テストを基本とし、アプリを起動せずに確かめられる処理には Unit テストも使ってよい
- ブラウザテストは書かない
- フレームワークやパッケージ（Laravel・Fortify など）の標準の動きを確かめるだけのテストは書かない
    - テストするのは、このプロジェクトのコードや設定が加えた・変えた振る舞い（ビュー、設定値、上書きしたレスポンス、自分でルートに付けたミドルウェアなど）
    - 例: Fortify が元から付けている auth がルートに付いていること、別のユーザーの認証リンクが拒否されることなどは確かめない
