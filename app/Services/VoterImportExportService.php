<?php

namespace App\Services;

use App\Models\ElectionPeriod;
use App\Models\Voter;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Reader\CSV\Reader as CsvReader;
use OpenSpout\Reader\XLSX\Reader as XlsxReader;
use OpenSpout\Writer\CSV\Writer as CsvWriter;
use OpenSpout\Writer\XLSX\Writer as XlsxWriter;
use Symfony\Component\HttpFoundation\StreamedResponse;

class VoterImportExportService
{
    public function __construct(
        private readonly VoterVerificationService $verificationService,
    ) {}

    /**
     * Import voters from CSV or XLSX file with duplicate NIM detection & format validation.
     *
     * @return array{imported: int, skipped_duplicates: int, errors: list<string>}
     */
    public function import(ElectionPeriod $period, UploadedFile $file): array
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $path = $file->getRealPath();

        $reader = match ($extension) {
            'xlsx' => new XlsxReader(),
            'csv', 'txt' => new CsvReader(),
            default => throw new \InvalidArgumentException('Format file harus .xlsx atau .csv'),
        };

        $reader->open($path);

        $headers = null;
        $rows = [];

        foreach ($reader->getSheetIterator() as $sheet) {
            foreach ($sheet->getRowIterator() as $rowIndex => $row) {
                $cells = array_map(fn ($cell) => trim((string) $cell->getValue()), $row->getCells());
                if (count(array_filter($cells, fn ($v) => $v !== '')) === 0) {
                    continue;
                }

                if ($headers === null) {
                    $headers = array_map([$this, 'normalizeHeader'], $cells);

                    continue;
                }

                $rows[] = ['line' => $rowIndex, 'cells' => $cells];
            }
            break; // First sheet only
        }

        $reader->close();

        if (! $headers) {
            throw new \InvalidArgumentException('File kosong atau header kolom tidak ditemukan.');
        }

        $existingNims = Voter::query()
            ->where('election_period_id', $period->id)
            ->pluck('nim')
            ->map(fn ($n) => strtoupper((string) $n))
            ->flip()
            ->all();

        $seenInFile = [];
        $toInsert = [];
        $errors = [];
        $skippedDuplicates = 0;

        foreach ($rows as $entry) {
            $line = $entry['line'];
            $assoc = $this->mapRow($headers, $entry['cells']);

            $nim = $this->verificationService->normalizeNim((string) ($assoc['nim'] ?? ''));
            $name = trim((string) ($assoc['name'] ?? ''));
            $studyProgram = trim((string) ($assoc['study_program'] ?? ''));
            $email = trim((string) ($assoc['email'] ?? ''));
            $batchYear = trim((string) ($assoc['batch_year'] ?? ''));
            $eligibleRaw = strtolower(trim((string) ($assoc['is_eligible'] ?? '1')));

            if ($nim === '') {
                $errors[] = "Baris {$line}: NIM kosong.";
                continue;
            }

            if (isset($existingNims[$nim]) || isset($seenInFile[$nim])) {
                $skippedDuplicates++;
                $errors[] = "Baris {$line}: NIM {$nim} duplikat (dilewati).";
                continue;
            }

            $isEligible = ! in_array($eligibleRaw, ['0', 'false', 'no', 'tidak', 'nonaktif'], true);

            $validator = Validator::make([
                'nim' => $nim,
                'name' => $name,
                'study_program' => $studyProgram,
                'email' => $email !== '' ? $email : null,
            ], [
                'nim' => ['required', 'string', 'min:4', 'max:32', 'regex:/^[A-Z0-9.\-_]+$/'],
                'name' => ['required', 'string', 'min:2', 'max:160'],
                'study_program' => ['required', 'string', 'max:120'],
                'email' => ['nullable', 'email', 'max:160'],
            ]);

            if ($validator->fails()) {
                $errors[] = "Baris {$line} (NIM {$nim}): ".implode('; ', $validator->errors()->all());
                continue;
            }

            $seenInFile[$nim] = true;
            $now = now();

            $toInsert[] = [
                'election_period_id' => $period->id,
                'nim' => $nim,
                'name' => $name,
                'study_program' => $studyProgram,
                'batch_year' => $batchYear !== '' ? mb_substr($batchYear, 0, 16) : null,
                'email' => $email !== '' ? strtolower($email) : null,
                'is_email_verified' => $email !== '',
                'is_eligible' => $isEligible,
                'verification_status' => 'pending',
                'has_voted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        if ($toInsert !== []) {
            DB::transaction(function () use ($toInsert) {
                foreach (array_chunk($toInsert, 200) as $chunk) {
                    Voter::insert($chunk);
                }
            });
        }

        return [
            'imported' => count($toInsert),
            'skipped_duplicates' => $skippedDuplicates,
            'errors' => $errors,
        ];
    }

    public function export(ElectionPeriod $period, string $format = 'xlsx'): StreamedResponse
    {
        $voters = Voter::query()
            ->where('election_period_id', $period->id)
            ->orderBy('nim')
            ->get();

        $filename = 'pemilih-'.$period->slug.'-'.now()->format('Ymd-His').'.'.($format === 'csv' ? 'csv' : 'xlsx');

        return response()->streamDownload(function () use ($voters, $format) {
            $writer = $format === 'csv' ? new CsvWriter() : new XlsxWriter();
            $writer->openToFile('php://output');

            $writer->addRow(Row::fromValues([
                'NIM',
                'Nama Lengkap',
                'Program Studi',
                'Angkatan',
                'Email',
                'Status Kelayakan',
                'Status Verifikasi',
                'Status Voting',
                'Waktu Memilih',
            ]));

            foreach ($voters as $voter) {
                $writer->addRow(Row::fromValues([
                    $voter->nim,
                    $voter->name,
                    $voter->study_program,
                    $voter->batch_year ?? '-',
                    $voter->email ?? '-',
                    $voter->is_eligible ? 'Memenuhi Syarat' : 'Tidak Memenuhi Syarat',
                    $voter->verification_status,
                    $voter->has_voted ? 'Sudah Memilih' : 'Belum Memilih',
                    $voter->voted_at ? $voter->voted_at->format('Y-m-d H:i:s') : '-',
                ]));
            }

            $writer->close();
        }, $filename, [
            'Content-Type' => $format === 'csv'
                ? 'text/csv; charset=UTF-8'
                : 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ]);
    }

    private function normalizeHeader(string $header): string
    {
        $clean = strtolower(trim(str_replace([' ', '-', '.'], '_', $header)));

        return match ($clean) {
            'nim', 'npm', 'nomor_induk_mahasiswa' => 'nim',
            'nama', 'nama_lengkap', 'name', 'full_name' => 'name',
            'prodi', 'program_studi', 'study_program', 'jurusan' => 'study_program',
            'email', 'email_resmi', 'official_email' => 'email',
            'angkatan', 'tahun_angkatan', 'batch_year' => 'batch_year',
            'layak', 'status_kelayakan', 'eligible', 'is_eligible' => 'is_eligible',
            default => $clean,
        };
    }

    private function mapRow(array $headers, array $cells): array
    {
        $result = [];
        foreach ($headers as $idx => $key) {
            $result[$key] = $cells[$idx] ?? '';
        }

        return $result;
    }
}
