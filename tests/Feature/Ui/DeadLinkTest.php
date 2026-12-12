<?php

namespace Tests\Feature\Ui;

use Tests\TestCase;

/**
 * P2-3: Lupa Password dan tautan mati (href="#") tidak ditampilkan.
 */
class DeadLinkTest extends TestCase
{
    public function test_login_tidak_menampilkan_lupa_password_atau_tautan_mati(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Lupa Password')
            ->assertDontSee('href="#"', false);
    }

    public function test_view_aktif_tidak_memuat_href_kosong(): void
    {
        $views = [
            'auth/login.blade.php',
            'auth/register.blade.php',
            'admin/atur_jadwal.blade.php',
            'admin/daftar_pertemuan.blade.php',
        ];

        foreach ($views as $view) {
            $isi = file_get_contents(resource_path('views/'.$view));

            $this->assertStringNotContainsString(
                'href="#"',
                $isi,
                'Tautan mati (href="#") masih ada di '.$view
            );
        }
    }
}
