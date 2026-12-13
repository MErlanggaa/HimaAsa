<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\ElectionPeriod;
use App\Models\Vote;
use App\Models\Voter;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EVotingSecurityTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_voting_landing_page_loads(): void
    {
        $this->get(route('voting.landing'))
            ->assertOk()
            ->assertSee('Pemilihan Raya Ketua');
    }

    public function test_unregistered_or_mismatched_identity_cannot_vote(): void
    {
        $this->post(route('voting.confirm'), [
            'nim' => '9999999',
            'name' => 'Tidak Terdaftar',
            'batch_year' => '2024',
        ])->assertSessionHasErrors('nim');

        // Wrong name/batch_year for existing NIM
        $this->post(route('voting.confirm'), [
            'nim' => '2401101',
            'name' => 'Nama Salah',
            'batch_year' => '2024',
        ])->assertSessionHasErrors('name');

        // Ineligible voter (2401109)
        $this->post(route('voting.confirm'), [
            'nim' => '2401109',
            'name' => 'Indra Wijaya',
            'batch_year' => '2022',
        ])->assertSessionHasErrors('nim');
    }

    public function test_complete_nim_name_batch_voting_flow_and_ballot_secrecy(): void
    {
        $period = ElectionPeriod::current();
        $voter = Voter::where('nim', '2401101')->firstOrFail();
        $candidate = Candidate::where('election_period_id', $period->id)->orderBy('order_number')->firstOrFail();

        // Verify with NIM, Name, and Batch Year
        $this->post(route('voting.confirm'), [
            'nim' => $voter->nim,
            'name' => $voter->name,
            'batch_year' => $voter->batch_year,
        ])->assertRedirect(route('voting.candidates'));

        // Can access candidates and candidate detail
        $this->get(route('voting.candidates'))->assertOk()->assertSee($candidate->chair_name);
        $this->get(route('voting.candidate.show', $candidate))->assertOk()->assertSee($candidate->vision);

        // Cannot vote without confirmation flag
        $this->post(route('voting.cast'), [
            'candidate_id' => $candidate->id,
        ])->assertSessionHasErrors('confirmed');

        // Cast confirmed vote
        $voteResponse = $this->post(route('voting.cast'), [
            'candidate_id' => $candidate->id,
            'confirmed' => '1',
        ]);

        $voteResponse->assertRedirect(route('voting.receipt'))
            ->assertSessionHas('vote_receipt_code');

        $this->get(route('voting.receipt'))
            ->assertOk()
            ->assertSee('Suara Anda Berhasil Direkam');

        // Voter cannot access candidates anymore after voting (session terminated)
        $this->get(route('voting.candidates'))->assertRedirect(route('voting.verify'));

        // Same NIM and Name cannot be used again
        $this->post(route('voting.confirm'), [
            'nim' => $voter->nim,
            'name' => $voter->name,
            'batch_year' => $voter->batch_year,
        ])->assertSessionHasErrors('nim');

        // Verify ballot secrecy schema guarantees
        $this->assertFalse(Schema::hasColumn('votes', 'voter_id'));
        $this->assertFalse(Schema::hasColumn('votes', 'nim'));
        $this->assertFalse(Schema::hasColumn('voters', 'candidate_id'));
        $this->assertFalse(Schema::hasColumn('voter_participations', 'candidate_id'));
        $this->assertSame(1, Vote::where('election_period_id', $period->id)->count());
        $this->assertTrue($voter->fresh()->has_voted);
    }
}
