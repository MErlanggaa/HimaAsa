<?php

use App\Http\Controllers\Admin\AspirationController as AdminAspirationController;
use App\Http\Controllers\Admin\AuditLogController;
use App\Http\Controllers\Admin\AuthController as AdminAuthController;
use App\Http\Controllers\Admin\CabinetMemberController;
use App\Http\Controllers\Admin\CandidateController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DivisionController;
use App\Http\Controllers\Admin\ElectionPeriodController;
use App\Http\Controllers\Admin\ElectionReportController;
use App\Http\Controllers\Admin\GalleryItemController;
use App\Http\Controllers\Admin\NewsPostController;
use App\Http\Controllers\Admin\OrganizationSettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VoterController;
use App\Http\Controllers\Admin\WorkProgramController;
use App\Http\Controllers\Voting\BallotController;
use App\Http\Controllers\Voting\VoterVerificationController;
use App\Http\Controllers\Voting\VotingLandingController;
use App\Http\Controllers\Website\AspirationController;
use App\Http\Controllers\Website\HomeController;
use App\Http\Controllers\Website\OrganizationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Official Website HIMA ASA
|--------------------------------------------------------------------------
*/
Route::get('/', HomeController::class)->name('home');
Route::get('/tentang', [OrganizationController::class, 'about'])->name('about');
Route::get('/sejarah', fn () => redirect()->route('about', ['#sejarah']))->name('history');
Route::get('/visi-misi', fn () => redirect()->route('about', ['#visi-misi']))->name('vision-mission');
Route::get('/kabinet', [OrganizationController::class, 'cabinet'])->name('cabinet');
Route::get('/divisi', [OrganizationController::class, 'divisions'])->name('divisions.index');
Route::get('/divisi/{division:slug}', [OrganizationController::class, 'divisionShow'])->name('divisions.show');
Route::get('/program-kerja', [OrganizationController::class, 'programs'])->name('programs.index');
Route::get('/program-kerja/{workProgram:slug}', [OrganizationController::class, 'programShow'])->name('programs.show');
Route::get('/berita', [OrganizationController::class, 'news'])->name('news.index');
Route::get('/berita/{newsPost:slug}', [OrganizationController::class, 'newsShow'])->name('news.show');
Route::get('/dokumentasi', [OrganizationController::class, 'gallery'])->name('gallery');
Route::get('/aspirasi', [AspirationController::class, 'index'])->name('aspirations.index');
Route::post('/aspirasi', [AspirationController::class, 'store'])->middleware('throttle:10,1')->name('aspirations.store');
Route::get('/kontak', [OrganizationController::class, 'contact'])->name('contact');
Route::post('/kontak', [OrganizationController::class, 'submitContact'])->middleware('throttle:10,1')->name('contact.submit');

/*
|--------------------------------------------------------------------------
| Sistem E-Voting HIMA ASA (/pemilihan)
|--------------------------------------------------------------------------
*/
Route::prefix('pemilihan')->name('voting.')->group(function () {
    Route::get('/', [VotingLandingController::class, 'index'])->name('landing');
    Route::post('/cek-bukti', [VotingLandingController::class, 'verifyReceipt'])
        ->middleware('throttle:20,1')
        ->name('verify-receipt');

    Route::get('/verifikasi', [VoterVerificationController::class, 'show'])->name('verify');
    Route::post('/verifikasi/konfirmasi', [VoterVerificationController::class, 'confirm'])
        ->middleware('throttle:15,1')
        ->name('confirm');
    Route::post('/keluar', [VoterVerificationController::class, 'logout'])->name('logout');
    Route::get('/bukti', [BallotController::class, 'receipt'])->name('receipt');

    Route::middleware('voter.session')->group(function () {
        Route::get('/kandidat', [BallotController::class, 'index'])->name('candidates');
        Route::get('/kandidat/{candidate}', [BallotController::class, 'show'])->name('candidate.show');
        Route::post('/vote', [BallotController::class, 'castVote'])->name('cast');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Panel (/admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'login'])->name('login.attempt');

    Route::middleware(['auth', 'admin.role'])->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');
        Route::get('/', DashboardController::class)->name('dashboard');

        // Modul Website Organisasi (Super Admin & Admin Website)
        Route::middleware('admin.role:super_admin,admin_website')
            ->prefix('website')
            ->name('website.')
            ->group(function () {
                Route::get('/pengaturan', [OrganizationSettingController::class, 'edit'])->name('settings.edit');
                Route::put('/pengaturan', [OrganizationSettingController::class, 'update'])->name('settings.update');

                Route::resource('divisi', DivisionController::class)
                    ->parameters(['divisi' => 'division'])
                    ->names('divisions')
                    ->except(['show']);

                Route::resource('kabinet', CabinetMemberController::class)
                    ->parameters(['kabinet' => 'cabinet'])
                    ->names('cabinet')
                    ->except(['show']);

                Route::resource('program-kerja', WorkProgramController::class)
                    ->parameters(['program-kerja' => 'program'])
                    ->names('programs')
                    ->except(['show']);

                Route::resource('berita', NewsPostController::class)
                    ->parameters(['berita' => 'news'])
                    ->names('news')
                    ->except(['show']);

                Route::resource('galeri', GalleryItemController::class)
                    ->parameters(['galeri' => 'gallery'])
                    ->names('gallery')
                    ->except(['show']);

                Route::get('/aspirasi', [AdminAspirationController::class, 'index'])->name('aspirations.index');
                Route::put('/aspirasi/{aspiration}', [AdminAspirationController::class, 'update'])->name('aspirations.update');
                Route::put('/pesan-kontak/{contactMessage}', [AdminAspirationController::class, 'updateMessage'])->name('contact-messages.update');
            });

        // Modul Pemilihan / E-Voting (Super Admin & Admin Pemilihan)
        Route::middleware('admin.role:super_admin,admin_pemilihan')
            ->prefix('pemilihan')
            ->name('election.')
            ->group(function () {
                Route::resource('periode', ElectionPeriodController::class)
                    ->parameters(['periode' => 'period'])
                    ->names('periods')
                    ->except(['show', 'destroy']);

                Route::resource('kandidat', CandidateController::class)
                    ->parameters(['kandidat' => 'candidate'])
                    ->names('candidates')
                    ->except(['show']);

                Route::get('/pemilih', [VoterController::class, 'index'])->name('voters.index');
                Route::post('/pemilih', [VoterController::class, 'store'])->name('voters.store');
                Route::put('/pemilih/{voter}', [VoterController::class, 'update'])->name('voters.update');
                Route::delete('/pemilih/hapus-massal', [VoterController::class, 'bulkDestroy'])->name('voters.bulk-destroy');
                Route::delete('/pemilih/{voter}', [VoterController::class, 'destroy'])->name('voters.destroy');
                Route::post('/pemilih/import', [VoterController::class, 'import'])->name('voters.import');
                Route::get('/pemilih/export', [VoterController::class, 'export'])->name('voters.export');
                Route::get('/pemilih/template', [VoterController::class, 'template'])->name('voters.template');

                Route::get('/laporan', [ElectionReportController::class, 'index'])->name('reports.index');
                Route::post('/laporan/{period}/publikasi', [ElectionReportController::class, 'togglePublish'])->name('reports.toggle-publish');
                Route::get('/laporan/{period}/export-csv', [ElectionReportController::class, 'exportSummaryCsv'])->name('reports.export-csv');
            });

        // Super Admin Only
        Route::middleware('admin.role:super_admin')->group(function () {
            Route::resource('pengguna', UserController::class)
                ->parameters(['pengguna' => 'user'])
                ->names('users')
                ->except(['show']);

            Route::get('/audit-log', [AuditLogController::class, 'index'])->name('audit-logs.index');
        });
    });
});
