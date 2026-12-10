<?php

namespace App\Services;

use App\Models\Campaign;
use App\Models\DonationLog;
use App\Models\Donor;
use App\Models\Phlebotomist;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BloodDonationService
{
    public function getPaginatedCampaigns(): LengthAwarePaginator
    {
        return Campaign::query()->latest()->paginate(10);
    }

    public function getPaginatedDonors(): LengthAwarePaginator
    {
        return Donor::with('donationLogs')
            ->withCount('donationLogs')
            ->latest()
            ->paginate(10);
    }

    public function getPaginatedDonationLogs(): LengthAwarePaginator
    {
        return DonationLog::with('donor')->latest()->paginate(10);
    }

    public function getDonorsForSelection(): Collection
    {
        return Donor::query()->orderBy('donor_name')->get();
    }

    public function createDonor(array $data): Donor
    {
        return DB::transaction(fn() => Donor::query()->create([
            'donor_name' => $this->cleanRequiredText($data['donor_name']),
            'blood_type' => $data['blood_type'],
            'email' => isset($data['email']) ? strtolower(trim($data['email'])) : null,
            'phone' => isset($data['phone']) ? trim($data['phone']) : null,
        ]));
    }

    public function updateDonor(Donor $donor, array $data): Donor
    {
        return DB::transaction(function () use ($donor, $data): Donor {
            $donor->update([
                'donor_name' => $this->cleanRequiredText($data['donor_name']),
                'blood_type' => $data['blood_type'],
                'email' => isset($data['email']) ? strtolower(trim($data['email'])) : null,
                'phone' => isset($data['phone']) ? trim($data['phone']) : null,
            ]);

            return $donor;
        });
    }

    public function deleteDonor(Donor $donor): void
    {
        if ($donor->donationLogs()->exists()) {
            throw ValidationException::withMessages([
                'donor' => 'This donor cannot be deleted because donation records are linked to them.',
            ]);
        }

        DB::transaction(fn() => $donor->delete());
    }

    public function createCampaign(array $data): Campaign
    {
        $cleaned = $this->cleanFields($data, [
            'campaign_name',
            'campaign_location',
            'notes',
        ]);
        $cleaned['campaign_name'] = $this->cleanRequiredText($data['campaign_name']);

        return DB::transaction(fn() => Campaign::query()->create($cleaned));
    }

    public function updateCampaign(Campaign $campaign, array $data): Campaign
    {
        return DB::transaction(function () use ($campaign, $data): Campaign {
            $cleaned = $this->cleanFields($data, [
                'campaign_name',
                'campaign_location',
                'notes',
            ]);
            $cleaned['campaign_name'] = $this->cleanRequiredText($data['campaign_name']);
            $campaign->update($cleaned);

            return $campaign;
        });
    }

    public function deleteCampaign(Campaign $campaign): void
    {
        DB::transaction(fn() => $campaign->delete());
    }

    public function createDonationLog(array $data): DonationLog
    {
        return DB::transaction(fn() => DonationLog::query()->create(
            $this->cleanDonationLogData($data)
        ));
    }

    public function updateDonationLog(DonationLog $donationLog, array $data): DonationLog
    {
        return DB::transaction(function () use ($donationLog, $data): DonationLog {
            $donationLog->update($this->cleanDonationLogData($data));

            return $donationLog;
        });
    }

    public function deleteDonationLog(DonationLog $donationLog): void
    {
        DB::transaction(fn() => $donationLog->delete());
    }

    public function createPhlebotomist(array $data): Phlebotomist
    {
        return DB::transaction(fn() => Phlebotomist::query()->create([
            'name' => trim($data['name']),
            'license_number' => strtoupper(trim($data['license_number'])),
            'phone' => isset($data['phone']) ? trim($data['phone']) : null,
            'email' => isset($data['email']) ? strtolower(trim($data['email'])) : null,
        ]));
    }

    public function updatePhlebotomist(Phlebotomist $phlebotomist, array $data): Phlebotomist
    {
        return DB::transaction(function () use ($phlebotomist, $data): Phlebotomist {
            $phlebotomist->update([
                'name' => trim($data['name']),
                'license_number' => strtoupper(trim($data['license_number'])),
                'phone' => isset($data['phone']) ? trim($data['phone']) : null,
                'email' => isset($data['email']) ? strtolower(trim($data['email'])) : null,
            ]);

            return $phlebotomist;
        });
    }

    public function deletePhlebotomist(Phlebotomist $phlebotomist): void
    {
        DB::transaction(fn() => $phlebotomist->delete());
    }

    private function cleanDonationLogData(array $data): array
    {
        $cleaned = $this->cleanFields($data, ['notes']);
        $cleaned['amount'] = $this->normalizeAmount($data['amount']);

        return $cleaned;
    }

    private function normalizeAmount(mixed $value): string
    {
        return number_format(round((float) $value, 2), 2, '.', '');
    }

    private function cleanFields(array $data, array $fields): array
    {
        foreach ($fields as $field) {
            if (isset($data[$field]) && is_string($data[$field])) {
                $data[$field] = $this->cleanText($data[$field]);
            }
        }

        return $data;
    }

    private function cleanText(string $value): string
    {
        return trim($value);
    }

    private function cleanRequiredText(string $value): string
    {
        return $this->cleanText($value);
    }

}
