<?php

namespace App\Filament\Exports;

use App\Models\Contact;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ContactExporter extends Exporter
{
    public static function getColumns(): array
    {
        return [
            ExportColumn::make('id')->label('ID'),
            ExportColumn::make('nom')->label('Nom'),
            ExportColumn::make('prenom')->label('Prénom'),
            ExportColumn::make('fonction')->label('Fonction'),
            ExportColumn::make('entreprise')->label('Entreprise'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('message')->label('Message')->limit(200),
            ExportColumn::make('created_at')->label('Date')->formatStateUsing(fn ($state) => optional($state)->format('Y-m-d H:i:s')),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Votre export est prêt. Vous pouvez le télécharger depuis les notifications.';
    }
}
