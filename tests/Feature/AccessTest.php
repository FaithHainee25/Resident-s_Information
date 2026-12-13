<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Livewire\Residents\Form;
use App\Models\Resident;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/residents')->assertRedirect('/login');
    }

    public function test_staff_cannot_manage_users_but_admin_can(): void
    {
        $staff = User::factory()->create(['role' => Role::Staff]);
        $admin = User::factory()->create(['role' => Role::Admin]);

        $this->actingAs($staff)->get('/admin/users')->assertRedirect('/dashboard');
        $this->actingAs($admin)->get('/admin/users')->assertOk();
    }

    public function test_inactive_accounts_are_logged_out(): void
    {
        $user = User::factory()->create(['is_active' => false]);

        $this->actingAs($user)->get('/dashboard')->assertRedirect('/login');
    }

    public function test_resident_form_validates_and_saves(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Form::class)
            ->set('form.first_name', 'Juan')
            ->call('save')
            ->assertHasErrors(['form.last_name', 'form.sex', 'form.birthdate', 'form.civil_status']);

        Livewire::test(Form::class)
            ->set('form.first_name', 'Juan')
            ->set('form.last_name', 'Dela Cruz')
            ->set('form.sex', 'Male')
            ->set('form.birthdate', '1950-05-01')
            ->set('form.civil_status', 'Married')
            ->call('save')
            ->assertHasNoErrors();

        $resident = Resident::sole();
        $this->assertTrue($resident->is_senior);
        $this->assertNull($resident->household_id);
    }
}
