<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AppLayoutTest extends TestCase
{
    public function test_layout_renders_header_logo_linking_to_top_page(): void
    {
        $view = $this->blade('<x-layouts.app>本文</x-layouts.app>');

        $view->assertSee('<a href="'.url('/').'"', false);
        $view->assertSee('src="'.asset('images/header_logo.png').'"', false);
        $view->assertSee('<title>'.config()->string('app.name').'</title>', false);
    }

    public function test_layout_renders_slot_inside_main(): void
    {
        $view = $this->blade('<x-layouts.app class="max-w-2xl">本文</x-layouts.app>');

        $view->assertSeeInOrder(['<main class="mx-auto pb-30 max-w-2xl">', '本文', '</main>'], false);
    }

    public function test_header_shows_login_link_to_guests(): void
    {
        $view = $this->blade('<x-layouts.app>本文</x-layouts.app>');

        $view->assertSee('<a href="'.route('login').'">ログイン</a>', false);
        $view->assertDontSee('ログアウト');
    }

    public function test_header_shows_logout_button_to_authenticated_users(): void
    {
        $this->actingAs(User::factory()->make());

        $view = $this->blade('<x-layouts.app>本文</x-layouts.app>');

        $view->assertSeeInOrder(['<form method="POST" action="'.route('logout').'">', 'ログアウト', '</form>'], false);
        $view->assertDontSee('>ログイン</a>', false);
    }

    public function test_header_shows_only_logo_when_logo_only_is_set(): void
    {
        $view = $this->blade('<x-layouts.app logo-only>本文</x-layouts.app>');

        $view->assertSee('src="'.asset('images/header_logo.png').'"', false);
        $view->assertDontSee('<nav', false);
    }
}
