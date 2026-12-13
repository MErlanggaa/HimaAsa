<?php

namespace Tests\Feature;

use App\Enums\ElectionStatus;
use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Models\User;
use App\Models\Voter;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class AdminRbacAndCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_role_based_access_control_enforces_module_boundaries(): void
    {
        $pemilih = User::where('email', 'pemilih@hima-asa.org')->firstOrFail();
        $adminWebsite = User::where('email', 'website@hima-asa.org')->firstOrFail();
        $adminPemilihan = User::where('email', 'pemilihan@hima-asa.org')->firstOrFail();
        $superAdmin = User::where('email', 'superadmin@hima-asa.org')->firstOrFail();

        // Pemilih cannot access admin dashboard
        $this->actingAs($pemilih)->get(route('admin.dashboard'))->assertStatus(403);

        // Admin Website can manage website, blocked from election & users
        $this->actingAs($adminWebsite)->get(route('admin.website.settings.edit'))->assertOk();
        $this->actingAs($adminWebsite)->get(route('admin.election.voters.index'))->assertStatus(403);
        $this->actingAs($adminWebsite)->get(route('admin.users.index'))->assertStatus(403);

        // Admin Pemilihan can manage election, blocked from website & users
        $this->actingAs($adminPemilihan)->get(route('admin.election.voters.index'))->assertOk();
        $this->actingAs($adminPemilihan)->get(route('admin.website.settings.edit'))->assertStatus(403);
        $this->actingAs($adminPemilihan)->get(route('admin.users.index'))->assertStatus(403);

        // Super Admin can access all modules
        $this->actingAs($superAdmin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.website.settings.edit'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.election.voters.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($superAdmin)->get(route('admin.audit-logs.index'))->assertOk();
    }

    public function test_candidate_cannot_be_deleted_when_election_is_active(): void
    {
        $adminPemilihan = User::where('email', 'pemilihan@hima-asa.org')->firstOrFail();
        $activePeriod = ElectionPeriod::current();
        $activeCandidate = Candidate::where('election_period_id', $activePeriod->id)->firstOrFail();

        $this->actingAs($adminPemilihan)
            ->delete(route('admin.election.candidates.destroy', $activeCandidate))
            ->assertSessionHasErrors('candidate');

        $this->assertDatabaseHas('candidates', ['id' => $activeCandidate->id]);

        // Draft period candidate CAN be deleted
        $draftPeriod = ElectionPeriod::create([
            'title' => 'Pemira Draft Uji',
            'slug' => 'pemira-draft-uji',
            'period_label' => '2027/2028',
            'starts_at' => now()->addDays(10),
            'ends_at' => now()->addDays(15),
            'status' => ElectionStatus::Draft,
        ]);

        $draftCandidate = Candidate::create([
            'election_period_id' => $draftPeriod->id,
            'order_number' => 1,
            'chair_name' => 'Calon Uji',
            'vice_name' => 'Wakil Uji',
            'vision' => 'Visi uji',
            'mission' => 'Misi uji',
            'work_programs' => 'Proker uji',
        ]);

        $this->actingAs($adminPemilihan)
            ->delete(route('admin.election.candidates.destroy', $draftCandidate))
            ->assertRedirect();

        $this->assertDatabaseMissing('candidates', ['id' => $draftCandidate->id]);
    }

    public function test_voter_csv_import_detects_duplicates_and_validates_rows(): void
    {
        $adminPemilihan = User::where('email', 'pemilihan@hima-asa.org')->firstOrFail();
        $period = ElectionPeriod::current();

        $csvContent = implode("\n", [
            'nim,nama_lengkap,program_studi,angkatan,email,status_kelayakan',
            '2401101,Duplikat Existing,Sistem Informasi,2024,dup@student.asa.ac.id,1',
            '2401501,Mahasiswa Baru Satu,Teknik Informatika,2024,baru1@student.asa.ac.id,1',
            '2401501,Duplikat Dalam File,Teknik Informatika,2024,dup2@student.asa.ac.id,1',
            '2401502,Mahasiswa Baru Dua,Sistem Informasi,2025,baru2@student.asa.ac.id,1',
        ]);

        $file = UploadedFile::fake()->createWithContent('voters.csv', $csvContent);

        $this->actingAs($adminPemilihan)
            ->post(route('admin.election.voters.import'), [
                'election_period_id' => $period->id,
                'file' => $file,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('voters', ['nim' => '2401501', 'name' => 'Mahasiswa Baru Satu']);
        $this->assertDatabaseHas('voters', ['nim' => '2401502', 'name' => 'Mahasiswa Baru Dua']);
        $this->assertSame(1, Voter::where('election_period_id', $period->id)->where('nim', '2401501')->count());
    }
}
