<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Http\Controllers\SubscriberController;
use App\Models\Subscriber;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\DB;

class ListSubscribers extends ListRecords
{
    protected static string $resource = SubscriberResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->using(function (array $data): Subscriber {
                    return DB::transaction(function () use ($data): Subscriber {
                        $subscriber = new Subscriber;
                        app(SubscriberController::class)->synchronizeAssignments($data, $subscriber);
                        $data['user_id'] = auth()->id();
                        $subscriber->fill($data)->save();

                        return $subscriber;
                    });
                })
                ->modalWidth('3xl')
                ->stickyModalHeader()
                ->stickyModalFooter(),
        ];
    }
}
