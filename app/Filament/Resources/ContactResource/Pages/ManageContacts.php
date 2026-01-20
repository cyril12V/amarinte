<?php

namespace App\Filament\Resources\ContactResource\Pages;

use App\Filament\Resources\ContactResource;
use Filament\Actions;
use Filament\Resources\Pages\ManageRecords;
use Filament\Notifications\Notification;

class ManageContacts extends ManageRecords
{
    protected static string $resource = ContactResource::class;
    
    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('export_xlsx')
                ->label('Exporter tous les contacts')
                ->icon('heroicon-o-arrow-down-tray')
                ->color('success')
                ->action(function () {
                    $contacts = \App\Models\Contact::orderBy('created_at', 'desc')->get();
                    
                    $filename = 'contacts_' . date('Y-m-d_His') . '.xlsx';
                    
                    // Utiliser OpenSpout pour créer un vrai fichier Excel
                    $writer = new \OpenSpout\Writer\XLSX\Writer();
                    
                    // Créer un fichier temporaire
                    $tempFile = tempnam(sys_get_temp_dir(), 'contacts_export_');
                    $writer->openToFile($tempFile);
                    
                    // En-têtes
                    $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues([
                        'ID',
                        'Date',
                        'Prénom',
                        'Nom',
                        'Email',
                        'Fonction',
                        'Entreprise',
                        'Message',
                        'Traité',
                        'Notes',
                    ]));
                    
                    // Données
                    foreach ($contacts as $contact) {
                        $writer->addRow(\OpenSpout\Common\Entity\Row::fromValues([
                            $contact->id,
                            $contact->created_at->format('d/m/Y H:i'),
                            $contact->prenom,
                            $contact->nom,
                            $contact->email,
                            $contact->fonction ?? '',
                            $contact->entreprise ?? '',
                            $contact->message ?? '',
                            $contact->traite ? 'Oui' : 'Non',
                            $contact->notes ?? '',
                        ]));
                    }
                    
                    $writer->close();
                    
                    Notification::make()
                        ->title('Export réussi')
                        ->success()
                        ->body('Le fichier Excel contient ' . $contacts->count() . ' contact(s).')
                        ->send();
                    
                    // Téléchargement instantané du fichier Excel
                    return response()->download($tempFile, $filename, [
                        'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                    ])->deleteFileAfterSend(true);
                }),
        ];
    }
}

