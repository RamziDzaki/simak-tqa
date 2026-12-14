<?php

namespace Tests\Feature;

use Tests\TestCase;

class SantriQrAttendanceTest extends TestCase
{
    public function test_halaman_utama_mengarahkan_tamu_ke_halaman_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }
}
