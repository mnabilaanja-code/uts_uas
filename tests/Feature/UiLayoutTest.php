<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\WasteSubmission;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UiLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_dashboard_uses_admin_layout_and_renders_flash_notifications(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->withSession(['success' => 'Data admin berhasil diperbarui.'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.admin')
            ->assertSee('Panel Admin')
            ->assertSee('data-flash="success"', false)
            ->assertSee('Data admin berhasil diperbarui.')
            ->assertSee('data-chart-section="waste-analytics"', false)
            ->assertSee('Komposisi Jenis Limbah')
            ->assertSee('Statistik Status Setoran');

        $this->actingAs($admin)
            ->withSession(['error' => 'Gagal memproses data admin.'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('data-flash="error"', false)
            ->assertSee('Gagal memproses data admin.');
    }

    public function test_peserta_pages_use_peserta_layout_and_render_flash_notifications(): void
    {
        $peserta = User::factory()->create(['role' => User::ROLE_PESERTA]);

        $this->actingAs($peserta)
            ->withSession(['success' => 'Setoran berhasil disimpan.'])
            ->get(route('peserta.dashboard'))
            ->assertOk()
            ->assertViewIs('dashboard.peserta')
            ->assertSee('Portal Peserta')
            ->assertSee('data-flash="success"', false)
            ->assertSee('Setoran berhasil disimpan.')
            ->assertSee('data-chart-section="waste-analytics"', false)
            ->assertSee('Komposisi Jenis Limbah')
            ->assertSee('Statistik Status Setoran');

        $this->actingAs($peserta)
            ->withSession(['error' => 'Terjadi kesalahan saat menyimpan setoran.'])
            ->get(route('peserta.submissions.index'))
            ->assertOk()
            ->assertViewIs('peserta.submissions.index')
            ->assertSee('Portal Peserta')
            ->assertSee('data-flash="error"', false)
            ->assertSee('Terjadi kesalahan saat menyimpan setoran.');
    }

    public function test_peserta_dashboard_charts_only_count_logged_in_peserta_data(): void
    {
        $pesertaA = User::factory()->create(['role' => User::ROLE_PESERTA]);
        $pesertaB = User::factory()->create(['role' => User::ROLE_PESERTA]);

        WasteSubmission::factory()->create([
            'user_id' => $pesertaA->id,
            'waste_type' => WasteSubmission::TYPE_BOTOL,
            'status' => WasteSubmission::STATUS_APPROVED,
            'points_earned' => 120,
        ]);

        WasteSubmission::factory()->count(3)->create([
            'user_id' => $pesertaB->id,
            'waste_type' => WasteSubmission::TYPE_KALENG,
            'status' => WasteSubmission::STATUS_PENDING,
            'points_earned' => 0,
        ]);

        $response = $this->actingAs($pesertaA)->get(route('peserta.dashboard'));

        $response->assertOk();
        $response->assertViewHas('chartStats', function (array $stats): bool {
            return $stats['total'] === 1
                && $stats['botol'] === 1
                && $stats['kaleng'] === 0
                && $stats['approved'] === 1
                && $stats['pending'] === 0
                && $stats['points'] === 120;
        });
    }
}
