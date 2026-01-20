<?php

namespace App\Filament\Resources\ExcellenceResource\Pages;

use App\Filament\Resources\ExcellenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExcellences extends ListRecords
{
    protected static string $resource = ExcellenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
