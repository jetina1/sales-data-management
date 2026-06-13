<?php

namespace App\Imports;

use App\Enums\Gender;
use App\Enums\RecordStatus;
use App\Models\FieldRecord;
use App\Repositories\Eloquent\FieldRecordRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class FieldRecordsImport implements ToCollection, WithHeadingRow
{
    protected int $totalRows = 0;
    protected int $successCount = 0;
    protected int $failedCount = 0;
    protected int $duplicateCount = 0;
    protected array $failedRows = [];

    public function __construct(
        protected FieldRecordRepository $repository,
        protected array $defaults,
        protected int $collectorId,
    ) {}

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $this->totalRows++;
            $rowNumber = $index + 2;
            $data = $this->mapRow($row);

            $validator = Validator::make($data, [
                'full_name' => 'required|string|max:255',
                'phone_number' => 'required|string|max:20',
                'gender' => 'required|in:male,female,other',
                'address' => 'required|string',
                'category' => 'required|string|max:100',
            ]);

            if ($validator->fails()) {
                $this->failedCount++;
                $this->failedRows[] = [
                    'row' => $rowNumber,
                    'data' => $row->toArray(),
                    'errors' => $validator->errors()->all(),
                ];
                continue;
            }

            if ($this->repository->isDuplicate($data['phone_number'], $data['full_name'])) {
                $this->duplicateCount++;
                $this->failedRows[] = [
                    'row' => $rowNumber,
                    'data' => $row->toArray(),
                    'errors' => ['Duplicate record (phone + name)'],
                ];
                continue;
            }

            FieldRecord::create([
                ...$data,
                'status' => RecordStatus::Pending->value,
                'collector_id' => $this->collectorId,
                'region_id' => $this->defaults['region_id'],
                'zone_id' => $this->defaults['zone_id'],
                'district_id' => $this->defaults['district_id'],
            ]);

            $this->successCount++;
        }
    }

    protected function mapRow(Collection $row): array
    {
        $gender = strtolower($row['gender'] ?? 'other');
        if (! in_array($gender, ['male', 'female', 'other'])) {
            $gender = 'other';
        }

        return [
            'full_name' => $row['full_name'] ?? $row['name'] ?? '',
            'phone_number' => $row['phone_number'] ?? $row['phone'] ?? '',
            'gender' => $gender,
            'address' => $row['address'] ?? '',
            'category' => $row['category'] ?? 'General',
            'notes' => $row['notes'] ?? null,
            'latitude' => $row['latitude'] ?? null,
            'longitude' => $row['longitude'] ?? null,
        ];
    }

    public function getTotalRows(): int { return $this->totalRows; }
    public function getSuccessCount(): int { return $this->successCount; }
    public function getFailedCount(): int { return $this->failedCount; }
    public function getDuplicateCount(): int { return $this->duplicateCount; }
    public function getFailedRows(): array { return $this->failedRows; }
}
