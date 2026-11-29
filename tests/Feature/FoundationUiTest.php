<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\MessageBag;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class FoundationUiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Direct Blade renders do not run the web middleware that shares errors.
        view()->share('errors', new ViewErrorBag);
    }

    public function test_landing_page_has_real_navigation_targets_and_no_unavailable_actions(): void
    {
        $response = $this->get('/');
        $response->assertOk()->assertSee('Akun tersedia; jadwal donor dan pengajuan darah belum dibuka.');
        foreach (['alur-donor', 'permintaan-darah', 'pertanyaan', 'tentang'] as $id) {
            $response->assertSee('id="'.$id.'"', false);
            $response->assertSee('#'.$id, false);
        }
        $response->assertSee('lang="id"', false)->assertSee('Lewati ke konten utama');
        $response->assertDontSee('href="#"', false);
        $response->assertSee(route('login'))->assertSee(route('register'));
    }

    public function test_private_endpoints_require_login_and_future_workflows_remain_unavailable(): void
    {
        foreach (['/dashboard', '/staff/dashboard', '/admin/dashboard'] as $path) {
            $this->get($path)->assertRedirect(route('login'));
        }
        foreach (['/donor/pendaftaran', '/permintaan-darah'] as $path) {
            $this->get($path)->assertNotFound();
        }
    }

    public function test_shared_layouts_render_without_private_data_or_placeholder_routes(): void
    {
        foreach (['user', 'internal'] as $layout) {
            $html = Blade::render('@extends("layouts.'.$layout.'") @section("heading", "Pengujian") @section("content") Konten sintetis @endsection');
            $this->assertStringContainsString('Konten sintetis', $html);
            $this->assertStringContainsString('Beranda publik', $html);
            $this->assertStringNotContainsString('/admin/users', $html);
        }
    }

    public function test_form_components_escape_values_and_connect_validation_errors(): void
    {
        $errors = (new ViewErrorBag)->put('default', new MessageBag(['name' => 'Nama wajib diisi.']));
        view()->share('errors', $errors);
        $html = Blade::render('<x-form.input name="name" label="Nama" :value="$value" :required="true" hint="Nama tampilan" />', [
            'value' => '<script>alert(1)</script>', 'errors' => $errors,
        ]);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('&lt;script&gt;', $html);
        $this->assertStringContainsString('aria-invalid="true"', $html);
        $this->assertStringContainsString('aria-describedby="name-hint name-error"', $html);
        $this->assertStringContainsString('for="name"', $html);
    }

    public function test_password_inputs_never_repopulate_old_input(): void
    {
        session()->flashInput(['password' => 'sensitive-value']);
        $html = Blade::render('<x-form.input name="password" label="Kata sandi" type="password" value="also-sensitive" />');
        $this->assertStringNotContainsString('sensitive', $html);
        $this->assertStringNotContainsString('value=', $html);
    }

    public function test_remaining_foundation_components_render_safely(): void
    {
        $html = Blade::render(<<<'BLADE'
            <x-card>
                <x-status-badge tone="success">Disetujui</x-status-badge>
                <x-feedback.alert tone="danger" title="Periksa isian">Ada kesalahan.</x-feedback.alert>
                <x-feedback.empty-state title="Belum ada data" description="Data akan tampil di sini." />
                <x-form.select name="region" label="Wilayah" :options="[1 => 'Contoh']" :value="1" />
                <x-form.textarea name="notes" label="Catatan" value="Contoh" />
                <x-button type="submit">Simpan</x-button>
            </x-card>
            BLADE);
        $this->assertStringContainsString('role="alert"', $html);
        $this->assertStringContainsString('value="1" selected', $html);
        $this->assertStringContainsString('type="submit"', $html);
    }
}
