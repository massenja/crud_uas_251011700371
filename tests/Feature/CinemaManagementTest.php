<?php

namespace Tests\Feature;

use App\Models\Film;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CinemaManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        $this->get(route('admin.dashboard'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.export-pdf'))
            ->assertRedirect(route('login'));

        $this->get(route('admin.storage-check'))
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_log_in_and_open_dashboard(): void
    {
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin'),
        ]);

        $this->post(route('login.authenticate'), [
            'username' => 'admin',
            'password' => 'admin',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Dashboard');
    }

    public function test_empty_film_form_returns_validation_errors(): void
    {
        $this->withSession(['admin_login' => true])
            ->post(route('admin.films.store'), [])
            ->assertSessionHasErrors(['gambar', 'judul', 'genre', 'sutradara', 'tahun_rilis']);
    }

    public function test_database_seeder_adds_catalog_admin_and_offline_images(): void
    {
        $this->seed();

        $this->assertSame(7, DB::table('films')->count());
        $this->assertSame(7, DB::table('menus')->count());
        $this->assertTrue(Hash::check('admin', User::where('username', 'admin')->value('password')));
        $this->assertFileExists(public_path('uploads/films/aksi-tanpa-batas.jpg'));
        $this->assertFileExists(public_path('uploads/menus/popcorn-karamel.jpg'));
    }

    public function test_admin_can_review_combined_pdf_report_in_browser(): void
    {
        $this->seed();

        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.export-pdf'));

        $response->assertOk()
            ->assertHeader('content-type', 'application/pdf')
            ->assertHeader('content-disposition', 'inline; filename=laporan-bioskop.pdf');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_admin_can_check_upload_directories(): void
    {
        $response = $this->withSession(['admin_login' => true])
            ->get(route('admin.storage-check'));

        $response->assertOk()
            ->assertSeeText('Film uploads: OK (write/read/delete)')
            ->assertSeeText('Menu uploads: OK (write/read/delete)');
    }

    public function test_public_detail_and_admin_catalog_pages_render(): void
    {
        $this->seed();
        $film = Film::firstOrFail();

        $this->get(route('films.show', $film))
            ->assertOk()
            ->assertSee($film->judul);

        $this->withSession(['admin_login' => true])
            ->get(route('admin.films.create'))
            ->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee('Judul Film');

        $this->get(route('admin.menus.create'))
            ->assertOk()
            ->assertSee('multipart/form-data', false)
            ->assertSee('Nama Menu');

        $this->get(route('admin.films.index'))->assertOk();
        $this->get(route('admin.menus.index'))->assertOk();
    }

    public function test_public_booking_pages_render_and_home_has_no_modal(): void
    {
        $this->seed();
        $film = Film::firstOrFail();
        $menu = Menu::firstOrFail();

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('id="orderModal"', false)
            ->assertSee(route('tickets.index'))
            ->assertSee(route('snacks.index'))
            ->assertSee($film->judul)
            ->assertSee(
                'class="home-card-link" href="'.route('order.film', $film->getKey()).'" aria-label="Pesan tiket film: '.$film->judul.'"',
                false,
            )
            ->assertDontSee($menu->nama_menu);

        $this->get(route('catalog'))
            ->assertOk()
            ->assertSee('placeholder="Cari judul, genre, atau sutradara..."', false)
            ->assertSee($film->judul)
            ->assertDontSee($menu->nama_menu)
            ->assertSee('Pilih Jam');

        $this->get(route('snacks.index'))
            ->assertOk()
            ->assertSee('placeholder="Cari popcorn, minuman, combo..."', false)
            ->assertSee($menu->nama_menu)
            ->assertDontSee($film->judul);

        $this->get(route('order.film', $film->getKey()))
            ->assertOk()
            ->assertSee('13:00')
            ->assertSee('A1')
            ->assertSee($film->judul)
            ->assertSee('id="customerCity"', false)
            ->assertSee('id="cinemaBranch"', false)
            ->assertSee('Jakarta Pusat')
            ->assertSee('Jakarta Selatan')
            ->assertSee('Jakarta Barat')
            ->assertSee('Jakarta Timur')
            ->assertSee('Jakarta Utara')
            ->assertSee('Bogor')
            ->assertSee('Depok')
            ->assertSee('Tangerang')
            ->assertSee('Tangerang Selatan')
            ->assertSee('Bekasi')
            ->assertSee('Cine man Blok M')
            ->assertSee('Cine man Botani Square')
            ->assertSee('Cine man Summarecon Mall Bekasi');

        $this->get(route('order.menu', $menu->getKey()))
            ->assertOk()
            ->assertSee('Jumlah Item')
            ->assertSee($menu->nama_menu);
    }
}
