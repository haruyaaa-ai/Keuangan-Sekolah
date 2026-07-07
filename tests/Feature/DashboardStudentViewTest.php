<?php

namespace Tests\Feature;

use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardStudentViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_dashboard_view_renders(): void
    {
        $user = User::factory()->create(['role' => 'siswa']);
        $siswa = Siswa::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user);

        $response = $this->get('/dashboard/siswa');

        $response->assertOk();
        $response->assertViewIs('dashboard.student');
    }
}
