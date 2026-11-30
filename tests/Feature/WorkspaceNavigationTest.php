<?php

namespace Tests\Feature;

use App\Enums\AccountStatus;
use App\Models\BloodCenter;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class WorkspaceNavigationTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_navigation_filters_and_notification_count(): void
    {
        $this->seed(DatabaseSeeder::class);
        $user = User::whereEmail('donor.demo@example.test')->sole();
        $this->get(route('inventory.summary'))->assertDontSee('id="workspace-sidebar"', false);
        $this->signIn($user)->get(route('inventory.summary'))->assertOk()->assertSee('id="workspace-sidebar"', false)
            ->assertSee('Notifikasi, 2 belum dibaca')->assertSee(route('user.bookings.index'));
        $this->get(route('user.schedules', ['q' => 'Aula UTD']))->assertSee('Lihat detail jadwal');
        $this->get(route('user.schedules', ['q' => 'tidak cocok']))->assertDontSee('Lihat detail jadwal');
        $this->get(route('user.bookings.index', ['q' => 'reguler', 'status' => 'approved']))->assertSee('Lihat detail pendaftaran');
        $this->get(route('user.bookings.index', ['q' => 'reguler', 'status' => 'pending']))->assertDontSee('Lihat detail pendaftaran');
        $this->post(route('user.notifications.read', $user->notifications()->first()->id));
        $this->get(route('user.notifications', ['tampil' => 'belum-dibaca']))->assertOk()->assertSee('Notifikasi, 1 belum dibaca')->assertDontSee('Sudah dibaca');
        $other = User::factory()->create(['account_status' => AccountStatus::Approved]);
        $this->signIn($other)->get(route('user.bookings.index', ['q' => 'reguler']))->assertDontSee('Lihat detail pendaftaran');
    }

    public function test_internal_sidebar_only_links_permitted_center_actions(): void
    {
        $this->seed(DatabaseSeeder::class);
        $center = BloodCenter::where('code', 'DEMO-UTD')->sole();
        $this->signIn(User::whereEmail('petugas.demo@example.test')->sole())->get(route('staff.center.show', $center))
            ->assertOk()->assertSee(route('staff.schedules.index', $center))->assertSee(route('staff.screenings', $center))
            ->assertDontSee(route('staff.inventory', $center));
        $this->signIn(User::whereEmail('admin.demo@example.test')->sole())->get(route('admin.dashboard'))
            ->assertOk()->assertSee('data-sidebar-toggle', false)->assertSee(route('admin.audit.index'));
    }
}
