<?php

namespace App\Filament\Resources\PartnershipIntroResource\Pages;

use App\Filament\Resources\PartnershipIntroResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPartnershipIntros extends ListRecords
{
    protected static string $resource = PartnershipIntroResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
