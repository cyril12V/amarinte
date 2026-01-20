<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PartnershipIntroResource\Pages;
use App\Filament\Resources\PartnershipIntroResource\RelationManagers;
use App\Models\PartnershipIntro;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PartnershipIntroResource extends Resource
{
    protected static ?string $model = PartnershipIntro::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    
    protected static ?string $modelLabel = 'Introduction Partenariats';
    
    protected static ?string $pluralModelLabel = 'Introductions Partenariats';
    
    protected static ?string $navigationLabel = 'Intro Partenariats';
    
    protected static ?string $navigationGroup = 'Partenariats';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->label('Titre')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('Ex: Nos Partenaires'),
                Forms\Components\Textarea::make('content')
                    ->label('Contenu')
                    ->required()
                    ->rows(6)
                    ->columnSpanFull()
                    ->placeholder('Entrez le texte d\'introduction pour la section partenariats...'),
                Forms\Components\Toggle::make('is_active')
                    ->label('Actif')
                    ->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')
                    ->label('Titre')
                    ->searchable(),
                Tables\Columns\TextColumn::make('content')
                    ->label('Contenu')
                    ->limit(100)
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= $column->getCharacterLimit()) {
                            return null;
                        }
                        return $state;
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListPartnershipIntros::route('/'),
            'create' => Pages\CreatePartnershipIntro::route('/create'),
            'edit' => Pages\EditPartnershipIntro::route('/{record}/edit'),
        ];
    }
}
