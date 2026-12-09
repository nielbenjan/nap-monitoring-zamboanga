<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Http\Controllers\SubscriberController;
use App\Models\Subscriber;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class EditSubscriber extends EditRecord
{
    protected static string $resource = SubscriberResource::class;

    public function getBreadcrumbs(): array
    {
        $breadcrumbs = parent::getBreadcrumbs();
        array_pop($breadcrumbs);

        return $breadcrumbs;
    }

    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        return DB::transaction(function () use ($record, $data): Model {
            $subscriber = Subscriber::query()->lockForUpdate()->findOrFail($record->getKey());
            app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
            $subscriber->update($data);

            return $subscriber;
        });
    }
}
