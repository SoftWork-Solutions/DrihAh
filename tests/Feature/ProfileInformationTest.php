<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Jetstream\Http\Livewire\UpdateProfileInformationForm;
use Livewire\Livewire;
use Tests\TestCase;

class ProfileInformationTest extends TestCase
{
    use RefreshDatabase;

    public function test_current_profile_information_is_available(): void
    {
        $this->actingAs($user = User::factory()->create());

        $component = Livewire::test(UpdateProfileInformationForm::class);

        $this->assertEquals($user->name, $component->state['name']);
        $this->assertEquals($user->email, $component->state['email']);
    }

    public function test_profile_information_can_be_updated(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create();
        $user->syncRoles(['atendente']);
        $this->actingAs($user);

        Livewire::test(UpdateProfileInformationForm::class)
            ->set('state', ['name' => 'Test Name', 'email' => $user->email])
            ->call('updateProfileInformation');

        $this->assertEquals('Test Name', $user->fresh()->name);
        $this->assertEquals($user->email, $user->fresh()->email);
    }

    public function test_common_user_cannot_update_profile_email(): void
    {
        $this->seed(PermissionSeeder::class);

        $user = User::factory()->create([
            'email' => 'common.user@example.com',
        ]);
        $user->syncRoles(['atendente']);
        $this->actingAs($user);

        Livewire::test(UpdateProfileInformationForm::class)
            ->set('state', ['name' => 'Test Name', 'email' => 'new.email@example.com'])
            ->call('updateProfileInformation')
            ->assertHasErrors(['email']);

        $this->assertEquals('common.user@example.com', $user->fresh()->email);
    }
}
