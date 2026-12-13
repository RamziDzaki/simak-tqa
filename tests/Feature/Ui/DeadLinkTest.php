<?php

namespace Tests\Feature\Ui;

use Tests\TestCase;

/**
 * P2-3: Lupa Password tampil sebagai tautan aktif dan tidak ada tautan mati (href="#").
 */
class DeadLinkTest extends TestCase
{
    public function test_login_menampilkan_tautan_lupa_password_yang_aktif(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Lupa Password')
            ->assertSee(route('password.request'))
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
