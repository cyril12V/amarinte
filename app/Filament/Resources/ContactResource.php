<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ContactResource\Pages;
use App\Models\Contact;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Tables\Actions\ExportAction;
use Filament\Tables\Actions\ExportBulkAction;

class ContactResource extends Resource
{
    protected static ?string $model = Contact::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope';
    
    protected static ?string $navigationLabel = 'Contacts';
    
    protected static ?string $modelLabel = 'Contact';
    
    protected static ?string $pluralModelLabel = 'Contacts';
    
    protected static ?string $navigationGroup = 'Gestion';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informations du contact')
                    ->schema([
                        Forms\Components\TextInput::make('prenom')
                            ->label('Prénom')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('nom')
                            ->label('Nom')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('fonction')
                            ->label('Fonction')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('entreprise')
                            ->label('Entreprise')
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('email')
                            ->label('Email')
                            ->email()
                            ->required()
                            ->maxLength(255),
                    ])->columns(2),
                
                Forms\Components\Section::make('Message')
                    ->schema([
                        Forms\Components\Textarea::make('message')
                            ->label('Message')
                            ->required()
                            ->rows(6)
                            ->columnSpanFull(),
                    ]),
                
                Forms\Components\Section::make('Suivi')
                    ->schema([
                        Forms\Components\Toggle::make('traite')
                            ->label('Traité')
                            ->default(false)
                            ->inline(false),
                        
                        Forms\Components\Textarea::make('notes')
                            ->label('Notes internes')
                            ->rows(4)
                            ->columnSpanFull()
                            ->helperText('Notes privées pour le suivi du contact'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\IconColumn::make('traite')
                    ->label('Traité')
                    ->boolean()
                    ->sortable()
                    ->trueIcon('heroicon-o-check-circle')
                    ->falseIcon('heroicon-o-x-circle')
                    ->trueColor('success')
                    ->falseColor('warning'),
                
                Tables\Columns\TextColumn::make('nom')
                    ->label('Nom')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                
                Tables\Columns\TextColumn::make('prenom')
                    ->label('Prénom')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('email')
                    ->label('Email')
                    ->searchable()
                    ->copyable()
                    ->icon('heroicon-m-envelope'),
                
                Tables\Columns\TextColumn::make('fonction')
                    ->label('Fonction')
                    ->searchable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('entreprise')
                    ->label('Entreprise')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('message')
                    ->label('Message')
                    ->limit(50)
                    ->searchable()
                    ->wrap()
                    ->toggleable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('traite')
                    ->label('Statut')
                    ->placeholder('Tous les contacts')
                    ->trueLabel('Traités uniquement')
                    ->falseLabel('Non traités uniquement'),
                
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('date_debut')
                            ->label('Du'),
                        Forms\Components\DatePicker::make('date_fin')
                            ->label('Au'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['date_debut'], fn ($query, $date) => $query->whereDate('created_at', '>=', $date))
                            ->when($data['date_fin'], fn ($query, $date) => $query->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\Action::make('marquer_traite')
                    ->label('Marquer traité')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->hidden(fn (Contact $record) => $record->traite)
                    ->requiresConfirmation()
                    ->action(fn (Contact $record) => $record->update(['traite' => true]))
                    ->successNotificationTitle('Contact marqué comme traité'),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\BulkAction::make('marquer_traite')
                        ->label('Marquer comme traités')
                        ->icon('heroicon-o-check-circle')
                        ->color('success')
                        ->requiresConfirmation()
                        ->action(fn ($records) => $records->each->update(['traite' => true]))
                        ->deselectRecordsAfterCompletion()
                        ->successNotificationTitle('Contacts marqués comme traités'),
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export_xlsx')
                    ->label('Exporter en Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function () {
                        return static::exportToXlsx();
                    }),
            ])
            ->emptyStateActions([
                //
            ])
            ->emptyStateHeading('Aucun contact')
            ->emptyStateDescription('Les contacts du formulaire s\'afficheront ici.')
            ->emptyStateIcon('heroicon-o-envelope');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ManageContacts::route('/'),
        ];
    }
    
    public static function canCreate(): bool
    {
        // Désactiver la création manuelle
        return false;
    }
    
    protected static function exportToXlsx()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        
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
        
        // Téléchargement instantané du fichier Excel
        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}

