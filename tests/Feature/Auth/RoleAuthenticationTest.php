<?php

namespace Tests\Feature\Auth;

use App\Models\DimDiagnosis;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Tests\TestCase;

class RoleAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_renders_without_public_registration_link(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
        $response->assertSee('direktur@sie-rs.com');
        $response->assertSee('admin@sie-rs.com');
        $response->assertDontSee('href="'.url('/register').'"', false);
    }

    public function test_public_registration_route_is_disabled(): void
    {
        $this->get('/register')->assertStatus(404);
        $this->post('/register', [])->assertStatus(404);
    }

    public function test_executive_is_redirected_to_executive_dashboard_after_login(): void
    {
        $executive = User::factory()->create([
            'role' => 'executive',
        ]);

        $response = $this->post('/login', [
            'email' => $executive->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($executive);
        $response->assertRedirect('/dashboard');
    }

    public function test_admin_is_redirected_to_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->assertAuthenticatedAs($admin);
        $response->assertRedirect('/admin/dashboard');
    }

    public function test_executive_can_access_dashboard_but_is_forbidden_from_admin_dashboard(): void
    {
        $executive = User::factory()->create([
            'role' => 'executive',
        ]);

        $this->actingAs($executive)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee($executive->name);

        $this->actingAs($executive)
            ->get('/admin/dashboard')
            ->assertStatus(403);
    }

    public function test_executive_can_search_the_clinical_drg_dictionary(): void
    {
        $executive = User::factory()->create([
            'role' => 'executive',
        ]);
        DimDiagnosis::create([
            'kode_drg' => '100',
            'name_diagnosis' => 'Diagnosis yang dicari',
            'keterangan_indonesia' => 'Keterangan klinis',
        ]);
        DimDiagnosis::create([
            'kode_drg' => '200',
            'name_diagnosis' => 'Diagnosis lain',
            'keterangan_indonesia' => null,
        ]);

        $response = $this->actingAs($executive)
            ->get('/dashboard?tab=diagnosis&search_diagnosis=100');

        $response->assertOk()
            ->assertSee('Kamus Klinis Diagnosis (DRG)')
            ->assertSee('Diagnosis yang dicari')
            ->assertViewHas('clinicalDiagnoses', function (LengthAwarePaginator $diagnoses): bool {
                return $diagnoses->count() === 1
                    && $diagnoses->first()->kode_drg === '100';
            })
            ->assertDontSee('Tambah Diagnosis DRG Baru');
    }

    public function test_admin_can_access_admin_dashboard_and_preview_executive_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/dashboard')
            ->assertStatus(200)
            ->assertSee($admin->name);

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertStatus(200)
            ->assertSee($admin->name);
    }
}
