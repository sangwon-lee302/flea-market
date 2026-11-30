<?php

namespace Tests\Feature;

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
}
