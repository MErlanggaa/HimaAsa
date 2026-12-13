<?php

namespace Tests\Feature;

use App\Models\Aspiration;
use App\Models\Division;
use App\Models\NewsPost;
use App\Models\WorkProgram;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebsitePagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_all_public_organization_pages_render_successfully(): void
    {
        $division = Division::firstOrFail();
        $program = WorkProgram::firstOrFail();
        $news = NewsPost::published()->firstOrFail();

        $routes = [
            route('home'),
            route('about'),
            route('cabinet'),
            route('divisions.index'),
            route('divisions.show', $division),
            route('programs.index'),
            route('programs.show', $program),
            route('news.index'),
            route('news.show', $news),
            route('gallery'),
            route('aspirations.index'),
            route('contact'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_student_can_submit_aspiration_and_track_status(): void
    {
        $response = $this->post(route('aspirations.store'), [
            'sender_name' => 'Mahasiswa Uji',
            'sender_nim' => '2401999',
            'study_program' => 'Sistem Informasi',
            'category' => 'Akademik',
            'subject' => 'Usulan Workshop Laravel Lanjutan',
            'message' => 'Mohon diadakan workshop pengembangan web lanjutan bagi mahasiswa semester 4.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('aspiration_code');

        $aspiration = Aspiration::where('subject', 'Usulan Workshop Laravel Lanjutan')->firstOrFail();
        $this->get(route('aspirations.index', ['kode' => $aspiration->tracking_code]))
            ->assertOk()
            ->assertSee($aspiration->tracking_code)
            ->assertSee('Baru Diterima');
    }

    public function test_visitor_can_submit_contact_message(): void
    {
        $response = $this->post(route('contact.submit'), [
            'name' => 'Mitra Kampus',
            'email' => 'mitra@example.com',
            'subject' => 'Penawaran Kerja Sama Seminar',
            'message' => 'Kami ingin mengajak HIMA ASA berkolaborasi dalam seminar teknologi nasional.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contact_messages', [
            'email' => 'mitra@example.com',
            'subject' => 'Penawaran Kerja Sama Seminar',
        ]);
    }
}
