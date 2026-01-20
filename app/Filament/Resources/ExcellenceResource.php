<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ExcellenceResource\Pages;
use App\Models\Excellence;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ExcellenceResource extends Resource
{
    protected static ?string $model = Excellence::class;

    protected static ?string $navigationIcon = 'heroicon-o-star';
    
    protected static ?string $navigationLabel = 'Points d\'excellence';
    
    protected static ?string $modelLabel = 'Point d\'excellence';
    
    protected static ?string $pluralModelLabel = 'Points d\'excellence';
    
    protected static ?string $navigationGroup = 'Contenu du site';
    
    protected static ?int $navigationSort = 4;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                
                Forms\Components\Textarea::make('description')
                    ->label('Description')
                    ->required()
                    ->rows(5)
                    ->columnSpanFull(),
                
                Forms\Components\Toggle::make('status')
                    ->label('Actif')
                    ->default(true),
                    
                Forms\Components\Hidden::make('icon')
                    ->default(function ($record) {
                        if (!$record) return 'pointexcellence/profondeur_de_champ.png';
                        return $record->icon;
                    }),
                    
                Forms\Components\Hidden::make('order')
                    ->default(function ($record) {
                        if (!$record) return \App\Models\Excellence::max('order') + 1;
                        return $record->order;
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable()
                    ->badge()
                    ->color('primary'),
                
                Tables\Columns\ImageColumn::make('icon')
                    ->label('Icône')
                    ->circular()
                    ->defaultImageUrl(url('/images/pointexcellence/profondeur_de_champ.png')),
                
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre (fixe)')
                    ->searchable()
                    ->sortable()
                    ->weight('medium'),
                
                Tables\Columns\TextColumn::make('description')
                    ->label('Texte (modifiable)')
                    ->limit(80)
                    ->searchable()
                    ->wrap(),
                
                Tables\Columns\ToggleColumn::make('status')
                    ->label('Actif')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Créé le')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order')
            ->filters([
                Tables\Filters\TernaryFilter::make('status')
                    ->label('Statut')
                    ->placeholder('Tous')
                    ->trueLabel('Actifs uniquement')
                    ->falseLabel('Inactifs uniquement'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->emptyStateHeading('Aucun point d\'excellence')
            ->emptyStateDescription('Créez votre premier point d\'excellence pour commencer.')
            ->emptyStateIcon('heroicon-o-star');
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
            'index' => Pages\ManageExcellences::route('/'),
        ];
    }
    
    public static function canCreate(): bool
    {
        // Ne permettre la création que si on a moins de 3 excellences
        return \App\Models\Excellence::count() < 3;
    }
    
    public static function canDelete($record): bool
    {
        // Empêcher la suppression des 3 excellences principales (id 1, 2, 3)
        return !in_array($record->id, [1, 2, 3]);
    }
}
