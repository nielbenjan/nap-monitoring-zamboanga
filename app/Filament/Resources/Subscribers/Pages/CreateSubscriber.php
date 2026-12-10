<?php

namespace App\Filament\Resources\Subscribers\Pages;

use App\Filament\Resources\Subscribers\SubscriberResource;
use App\Models\Subscriber;
use Filament\Resources\Pages\CreateRecord;

class CreateSubscriber extends CreateRecord
{
    protected static string $resource = SubscriberResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['subscriber_name'] = Subscriber::formatStructuredName($data);

        return $data;
    }
}
