<?php

namespace App\Filament\Resources\ExcellenceResource\Pages;

use App\Filament\Resources\ExcellenceResource;
use Filament\Resources\Pages\CreateRecord;

class CreateExcellence extends CreateRecord
{
    protected static string $resource = ExcellenceResource::class;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
