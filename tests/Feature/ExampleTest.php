<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_tamu_diarahkan_dari_halaman_utama(): void
{
    $response = $this->get('/');

    $response->assertRedirect();
}
}
