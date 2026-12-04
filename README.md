# COACHTECH フリマ

## 環境構築

Docker が必要です。

```bash
git clone git@github.com:sangwon-lee302/flea-market.git
cd flea-market
cp .env.example .env
docker run --rm -u "$(id -u):$(id -g)" -v "$(pwd):/app" -w /app composer:latest composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan key:generate
./vendor/bin/sail artisan migrate
./vendor/bin/sail artisan storage:link
./vendor/bin/sail npm install
./vendor/bin/sail npm run build
```

- アプリケーション: http://localhost
- Mailpit: http://localhost:8025

開発中は `./vendor/bin/sail npm run dev` で Vite の開発サーバーを起動します。

## テスト

```bash
./vendor/bin/sail test
```

## 仕様の補足

仕様書に書かれていないことや、解釈が分かれることについて決めた振る舞いは、[docs/spec-supplement.md](docs/spec-supplement.md) にまとめています。コンビニ支払いでは購入が記録されないことや、二重購入を防がないことなど、このアプリの制限もここに書いています。
