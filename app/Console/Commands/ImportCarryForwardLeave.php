<?php

namespace App\Console\Commands;

use App\Models\LeaveBalance;
use App\Services\LeaveService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class ImportCarryForwardLeave extends Command
{
    private const HEADER = ['employee_email', 'leave_type_code', 'days', 'note'];

    protected $signature = 'leave:import-carry-forward
                            {file : Path to the UTF-8 CSV file}
                            {--year= : Year the carried leave is used in, defaults to the current year}';

    protected $description = 'Import the leave carried from the previous year, all rows or none';

    public function handle(LeaveService $leaveService): int
    {
        $year = $this->option('year') ?? (string) now()->year;

        if (! preg_match('/^\d{4}$/', $year)) {
            $this->error("Invalid year [{$year}], expected Y.");

            return self::FAILURE;
        }

        $year = (int) $year;
        $expiryDate = LeaveBalance::carryForwardExpiryDate($year);

        if (today()->gt($expiryDate)) {
            $this->error("Leave carried to {$year} already expired on {$expiryDate->toDateString()}.");

            return self::FAILURE;
        }

        $rows = $this->readRows($this->argument('file'));

        if ($rows === null) {
            return self::FAILURE;
        }

        $errors = $leaveService->importCarryForward($rows, $year);

        if ($errors !== []) {
            foreach ($errors as $error) {
                $this->error($error);
            }

            $this->error('Nothing was imported.');

            return self::FAILURE;
        }

        $this->info('Imported the carried leave of '.count($rows)." row(s) for {$year}.");

        return self::SUCCESS;
    }

    private function readRows(string $path): ?array
    {
        if (! is_file($path) || ! is_readable($path)) {
            $this->error("Cannot read file [{$path}].");

            return null;
        }

        $contents = Str::chopStart(File::get($path), "\u{FEFF}");

        if (! mb_check_encoding($contents, 'UTF-8')) {
            $this->error('The file must be saved as UTF-8.');

            return null;
        }

        $lines = $this->parseCsv($contents);

        if (($lines[0] ?? null) !== self::HEADER) {
            $this->error('Invalid header, expected ['.implode(',', self::HEADER).'].');

            return null;
        }

        unset($lines[0]);
        $rows = [];

        foreach ($lines as $index => $fields) {
            if (implode('', $fields) === '') {
                continue;
            }

            $line = $index + 1;

            if (count($fields) > count(self::HEADER)) {
                $this->error("Line {$line}: expected ".count(self::HEADER).' columns, found '.count($fields).'.');

                return null;
            }

            // Excel may leave out trailing empty columns
            $rows[] = ['line' => $line, ...array_combine(self::HEADER, array_pad($fields, count(self::HEADER), ''))];
        }

        if ($rows === []) {
            $this->error('The file has no data rows.');

            return null;
        }

        return $rows;
    }

    private function parseCsv(string $contents): array
    {
        $stream = fopen('php://temp', 'r+');
        fwrite($stream, $contents);
        rewind($stream);

        $lines = [];

        while (($fields = fgetcsv($stream, escape: '')) !== false) {
            $lines[] = array_map(fn (?string $field): string => trim((string) $field), $fields);
        }

        fclose($stream);

        return $lines;
    }
}
