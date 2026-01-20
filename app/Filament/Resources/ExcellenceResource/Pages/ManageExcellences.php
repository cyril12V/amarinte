<?php

namespace App\Filament\Resources\ExcellenceResource\Pages;

use App\Filament\Resources\ExcellenceResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;

class ManageExcellences extends ManageRecords
{
    protected static string $resource = ExcellenceResource::class;
    
    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
