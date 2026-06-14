<?php

namespace App\Services;

use App\Enums\RegistrationType;
use App\Models\RegistrationOperator;
use App\Models\SalesRegistration;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegistrationOperatorService
{
    public function __construct(protected SalesRegistrationService $registrations) {}

    public function create(SalesRegistration $registration, array $data, User $admin): RegistrationOperator
    {
        return DB::transaction(function () use ($registration, $data, $admin) {
            $firstName = trim($data['first_name']);
            $phone = trim($data['phone_number']);

            $operator = RegistrationOperator::create([
                'sales_registration_id' => $registration->id,
                'operator_code' => $this->generateOperatorCode($firstName, $phone),
                'username' => $this->generateUsername($firstName),
                'first_name' => $firstName,
                'last_name' => trim($data['last_name']),
                'phone_number' => $phone,
                'age' => (int) $data['age'],
                'sex' => $data['sex'],
                'created_by' => $admin->id,
            ]);

            if ($registration->type === RegistrationType::Agent) {
                $this->registrations->syncAgentActivationStatus($registration->fresh(['operators']));
            }

            return $operator;
        });
    }

    public function previewOperatorCode(string $firstName, string $phone): string
    {
        return $this->buildOperatorCodeBase($firstName, $phone);
    }

    public function previewUsername(string $firstName): string
    {
        return $this->buildUsernameBase($firstName);
    }

    public function generateOperatorCode(string $firstName, string $phone): string
    {
        return $this->ensureUnique('operator_code', $this->buildOperatorCodeBase($firstName, $phone));
    }

    public function generateUsername(string $firstName): string
    {
        return $this->ensureUnique('username', $this->buildUsernameBase($firstName));
    }

    protected function buildOperatorCodeBase(string $firstName, string $phone): string
    {
        $prefix = $this->normalizeFirstName($firstName);
        $digits = preg_replace('/\D+/', '', $phone) ?: '00';

        return $prefix.substr($digits, -2);
    }

    protected function buildUsernameBase(string $firstName): string
    {
        return $this->normalizeFirstName($firstName).'AR';
    }

    protected function normalizeFirstName(string $firstName): string
    {
        $letters = preg_replace('/[^A-Za-z]/', '', trim($firstName));

        return strtoupper($letters !== '' ? $letters : 'OP');
    }

    protected function ensureUnique(string $column, string $base): string
    {
        $candidate = $base;
        $suffix = 1;

        while (RegistrationOperator::query()->where($column, $candidate)->exists()) {
            $candidate = $base.$suffix;
            $suffix++;
        }

        return $candidate;
    }
}
