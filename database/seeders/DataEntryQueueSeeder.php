<?php

namespace Database\Seeders;

use App\Enums\DataEntryQueueStatus;
use App\Enums\UserRole;
use App\Models\DataEntryQueueItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DataEntryQueueSeeder extends Seeder
{
    public function run(): void
    {
        $officers = User::where('role', UserRole::DataEntryOfficer)->orderBy('id')->take(2)->get();
        $admin = User::where('role', UserRole::Admin)->first();
        $collectors = User::where('role', UserRole::FieldCollector)->orderBy('id')->take(2)->get();

        if ($officers->isEmpty() || ! $admin) {
            return;
        }

        $year = now()->format('Y');
        $demoCodes = collect(range(1, 10))
            ->map(fn (int $n) => sprintf('DE-%s-%05d', $year, $n))
            ->all();

        // Allow re-running the seeder without reference_code unique violations.
        DataEntryQueueItem::withTrashed()
            ->whereIn('reference_code', $demoCodes)
            ->forceDelete();

        Storage::disk('public')->makeDirectory('data-entry-queue');

        $officer1 = $officers->get(0);
        $officer2 = $officers->get(1) ?? $officers->get(0);
        $collector1 = $collectors->get(0);
        $collector2 = $collectors->get(1) ?? $collectors->get(0);

        $samples = [
            // Admin direct upload (not a collector submission)
            ['title' => 'Admin upload — Bole Trading', 'status' => DataEntryQueueStatus::Todo, 'assigned_to' => $officer1->id, 'collector_id' => null, 'created_by' => $admin->id],

            // Collector 1 submissions (pending distribution)
            ['title' => 'Collector 1 — TIN certificate scan', 'status' => DataEntryQueueStatus::Todo, 'assigned_to' => null, 'collector_id' => $collector1?->id, 'created_by' => $collector1?->id ?? $admin->id],
            ['title' => 'Collector 1 — Business license', 'status' => DataEntryQueueStatus::Todo, 'assigned_to' => null, 'collector_id' => $collector1?->id, 'created_by' => $collector1?->id ?? $admin->id],

            // Collector 2 submissions (pending distribution)
            ['title' => 'Collector 2 — Bank form', 'status' => DataEntryQueueStatus::Todo, 'assigned_to' => null, 'collector_id' => $collector2?->id, 'created_by' => $collector2?->id ?? $admin->id],
            ['title' => 'Collector 2 — Trade license renewal', 'status' => DataEntryQueueStatus::Todo, 'assigned_to' => null, 'collector_id' => $collector2?->id, 'created_by' => $collector2?->id ?? $admin->id],

            // Already assigned work split across 2 officers (to show isolation)
            ['title' => 'Assigned to Officer 1 — Hawassa branch', 'status' => DataEntryQueueStatus::Doing, 'assigned_to' => $officer1->id, 'collector_id' => $collector1?->id, 'created_by' => $collector1?->id ?? $admin->id, 'started_at' => now()->subHour()],
            ['title' => 'Assigned to Officer 2 — Kazanchis', 'status' => DataEntryQueueStatus::Doing, 'assigned_to' => $officer2->id, 'collector_id' => $collector2?->id, 'created_by' => $collector2?->id ?? $admin->id, 'started_at' => now()->subMinutes(40)],

            ['title' => 'Submitted by Officer 1 — Merkato', 'status' => DataEntryQueueStatus::Submitted, 'assigned_to' => $officer1->id, 'collector_id' => $collector1?->id, 'created_by' => $collector1?->id ?? $admin->id, 'started_at' => now()->subDays(2), 'submitted_at' => now()->subDay(), 'external_reference' => 'CBE-EXT-20001'],
            ['title' => 'Submitted by Officer 2 — Piassa', 'status' => DataEntryQueueStatus::Submitted, 'assigned_to' => $officer2->id, 'collector_id' => $collector2?->id, 'created_by' => $collector2?->id ?? $admin->id, 'started_at' => now()->subDays(3), 'submitted_at' => now()->subDays(2), 'external_reference' => 'CBE-EXT-20002'],
        ];

        foreach ($samples as $i => $sample) {
            $code = sprintf('DE-%s-%05d', $year, $i + 1);
            $path = 'data-entry-queue/demo-'.($i + 1).'.pdf';
            if (! Storage::disk('public')->exists($path)) {
                Storage::disk('public')->put($path, '%PDF-1.4 demo placeholder');
            }

            DataEntryQueueItem::create([
                'reference_code' => $code,
                'title' => $sample['title'],
                'description' => 'Demo document for data entry workflow',
                'file_name' => basename($path),
                'file_path' => $path,
                'mime_type' => 'application/pdf',
                'file_size' => 1024,
                'status' => $sample['status'],
                'assigned_to' => $sample['assigned_to'],
                'assigned_by' => $sample['assigned_to'] ? $admin->id : null,
                'created_by' => $sample['created_by'],
                'collector_id' => $sample['collector_id'],
                'started_at' => $sample['started_at'] ?? null,
                'submitted_at' => $sample['submitted_at'] ?? null,
                'external_reference' => $sample['external_reference'] ?? null,
            ]);
        }
    }
}
