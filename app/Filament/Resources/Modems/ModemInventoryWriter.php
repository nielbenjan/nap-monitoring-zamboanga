<?php

namespace App\Filament\Resources\Modems;

use App\Models\Modem;
use App\Models\Package;
use App\Models\Subscriber;
use App\Models\SubscriberModemAssignment;
use App\Models\SubscriberPackageAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ModemInventoryWriter
{
    /** @param array<string, mixed> $data */
    public function create(array $data): Modem
    {
        return DB::transaction(function () use ($data): Modem {
            $packageIds = $this->packageIds($data);
            $this->validatePackageIds($packageIds);

            if (($data['status'] ?? null) === 'In Use') {
                throw ValidationException::withMessages([
                    'status' => 'A modem can only be marked In Use when assigned to a subscriber.',
                ]);
            }

            if (($data['status'] ?? null) === 'Available' && $packageIds === []) {
                throw ValidationException::withMessages([
                    'packages' => 'Choose at least one package for an available modem.',
                ]);
            }

            $modem = Modem::query()->create(Arr::except($data, ['packages']));
            $modem->packages()->sync($packageIds);

            return $modem;
        });
    }

    /** @param array<string, mixed> $data */
    public function update(Modem $modem, array $data): Modem
    {
        return DB::transaction(function () use ($modem, $data): Modem {
            $lockedModem = Modem::query()->lockForUpdate()->findOrFail($modem->getKey());
            $packageIds = $this->packageIds($data);
            $this->validatePackageIds($packageIds, $lockedModem);

            $hasAssignedSubscribers = SubscriberModemAssignment::query()
                ->where('modem_id', $lockedModem->getKey())
                ->whereNull('released_at')
                ->whereHas('subscriber')
                ->exists()
                || Subscriber::query()->where('modem_id', $lockedModem->getKey())->exists();

            if ($hasAssignedSubscribers && ($data['status'] ?? null) !== 'In Use') {
                throw ValidationException::withMessages([
                    'status' => 'This modem is assigned to a subscriber and must remain In Use.',
                ]);
            }

            if (! $hasAssignedSubscribers && ($data['status'] ?? null) === 'In Use') {
                throw ValidationException::withMessages([
                    'status' => 'A modem can only be marked In Use when assigned to a subscriber.',
                ]);
            }

            if (($data['status'] ?? null) === 'Available' && $packageIds === []) {
                throw ValidationException::withMessages([
                    'packages' => 'Choose at least one package for an available modem.',
                ]);
            }

            $assignedPackageRemoval = SubscriberPackageAssignment::query()
                ->where('modem_id', $lockedModem->getKey())
                ->whereNotIn('package_id', $packageIds)
                ->whereHas('subscriber')
                ->exists();

            if ($assignedPackageRemoval) {
                throw ValidationException::withMessages([
                    'packages' => 'A package assigned to a current subscriber cannot be removed from this modem.',
                ]);
            }

            $lockedModem->update(Arr::except($data, ['packages']));
            $lockedModem->packages()->sync($packageIds);

            Subscriber::query()
                ->where('modem_id', $lockedModem->getKey())
                ->update(['serial_no' => $lockedModem->serial_number]);

            return $lockedModem;
        });
    }

    /** @param array<string, mixed> $data
     * @return array<int, string>
     */
    private function packageIds(array $data): array
    {
        return collect($data['packages'] ?? [])
            ->filter()
            ->map(fn (string|int $packageId): string => (string) $packageId)
            ->unique()
            ->values()
            ->all();
    }

    /** @param array<int, string> $packageIds */
    private function validatePackageIds(array $packageIds, ?Modem $modem = null): void
    {
        if ($packageIds === []) {
            return;
        }

        $existingPackageIds = $modem?->packages()->pluck('packages.package_id')->all() ?? [];

        $activePackageCount = Package::query()
            ->whereIn('package_id', $packageIds)
            ->where(fn (Builder $query): Builder => $query
                ->where('status', true)
                ->when($existingPackageIds !== [], fn (Builder $query): Builder => $query->orWhereIn('package_id', $existingPackageIds)))
            ->count();

        if ($activePackageCount !== count($packageIds)) {
            throw ValidationException::withMessages([
                'packages' => 'Choose only active packages.',
            ]);
        }
    }
}
