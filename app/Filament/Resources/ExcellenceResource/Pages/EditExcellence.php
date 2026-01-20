<?php

namespace App\Filament\Resources\ExcellenceResource\Pages;

use App\Filament\Resources\ExcellenceResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditExcellence extends EditRecord
{
    protected static string $resource = ExcellenceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
