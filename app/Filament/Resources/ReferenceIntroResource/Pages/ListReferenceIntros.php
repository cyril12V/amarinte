<?php

namespace App\Filament\Resources\ReferenceIntroResource\Pages;

use App\Filament\Resources\ReferenceIntroResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListReferenceIntros extends ListRecords
{
    protected static string $resource = ReferenceIntroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
