<?php

namespace App\Observers;

use App\Models\AuditLog;
use App\Models\Modem;
use Illuminate\Database\Eloquent\Model;

class AuditableObserver
{
    public function created(Model $model): void
    {
        $this->record($model, 'created', array_keys($model->getAttributes()));
    }

    public function updated(Model $model): void
    {
        $changes = $model->getChanges();
        $metadata = [];
        $action = 'updated';

        if ($model instanceof Modem) {
            if (array_key_exists('status', $changes)) {
                $action = 'status_changed';
                $previous = $model->getPrevious();
                $metadata['status'] = [
                    'from' => $previous['status'] ?? null,
                    'to' => $changes['status'],
                ];
            }

            if (array_key_exists('current_location', $changes)) {
                $metadata['location'] = $changes['current_location'];
            }
        }

        $this->record($model, $action, array_keys($changes), $metadata);
    }

    public function deleted(Model $model): void
    {
        $action = method_exists($model, 'trashed') && $model->trashed() ? 'archived' : 'deleted';
        $this->record($model, $action);
    }

    public function restored(Model $model): void
    {
        $this->record($model, 'restored');
    }

    /** @param array<int, string> $changedFields */
    private function record(Model $model, string $action, array $changedFields = [], array $metadata = []): void
    {
        $sensitive = ['password', 'remember_token', 'api_token', 'secret', 'community', 'private_key'];
        $changedFields = array_values(array_filter(
            $changedFields,
            fn (string $field): bool => ! in_array(strtolower($field), $sensitive, true)
                && ! str_contains(strtolower($field), 'password')
                && ! str_contains(strtolower($field), 'secret'),
        ));

        AuditLog::query()->create([
            'user_id' => auth()->id(),
            'action' => $action,
            'auditable_type' => $model::class,
            'auditable_id' => (string) $model->getKey(),
            'subject_label' => $this->subjectLabel($model),
            'metadata' => ($changedFields === [] && $metadata === [])
                ? null
                : [...$metadata, 'changed_fields' => $changedFields],
        ]);
    }

    private function subjectLabel(Model $model): ?string
    {
        foreach (['olt_name', 'lcp_name', 'nap_name', 'subscriber_name', 'name', 'device_code', 'serial_number'] as $attribute) {
            $value = $model->getAttribute($attribute);

            if (is_string($value) && $value !== '') {
                return mb_substr($value, 0, 255);
            }
        }

        return null;
    }
}
