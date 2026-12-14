<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Concerns\ArchiveHeaderAction;
use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Http\Controllers\SubscriberController;
use App\Models\Subscriber;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ArchiveHeaderAction::make('subscribers'),
            CreateAction::make()
                ->modalHeading('Register New Subscriber')
                ->createAnother(false)
                ->using(function (array $data): Subscriber {
                    $data['subscriber_name'] = Subscriber::formatStructuredName($data);

                    return DB::transaction(function () use ($data): Subscriber {
                        $subscriber = new Subscriber;
                        $data['user_id'] = auth()->id();
                        $subscriber->fill(Arr::except($data, ['services']))->save();
                        app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
                        $subscriber->update($data);

                        return $subscriber;
                    });
                })
                ->modalWidth('2xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
