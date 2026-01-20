<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AboutPageResource\Pages;
use App\Models\AboutPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AboutPageResource extends Resource
{
    protected static ?string $model = AboutPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-circle';
    
    protected static ?string $navigationLabel = 'Qui sommes-nous';
    
    protected static ?string $modelLabel = 'Page Qui sommes-nous';
    
    protected static ?string $pluralModelLabel = 'Page Qui sommes-nous';
    
    protected static ?string $navigationGroup = 'Contenu du site';
    
    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Biographie d\'Annick SVAY-DELECROIX')
                    ->description('Modifiez le texte de la biographie')
                    ->schema([
                        Forms\Components\RichEditor::make('biography')
                            ->label('Texte de la biographie')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ])
                            ->helperText('Le texte sera automatiquement divisé en paragraphes'),
                    ]),
                
                Forms\Components\Section::make('Question 1 - Interview')
                    ->schema([
                        Forms\Components\TextInput::make('question_1')
                            ->label('Question 1')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('Ex: Que signifie Amarinte ?'),
                        
                        Forms\Components\RichEditor::make('answer_1')
                            ->label('Réponse 1')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ])
                            ->helperText('La réponse sera divisée en paragraphes automatiquement'),
                    ]),
                
                Forms\Components\Section::make('Question 2 - Interview')
                    ->schema([
                        Forms\Components\TextInput::make('question_2')
                            ->label('Question 2')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('Ex: Quelle est votre approche ?'),
                        
                        Forms\Components\RichEditor::make('answer_2')
                            ->label('Réponse 2')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ])
                            ->helperText('La réponse sera divisée en paragraphes automatiquement'),
                    ]),
                
                Forms\Components\Section::make('Question 3 - Interview')
                    ->schema([
                        Forms\Components\TextInput::make('question_3')
                            ->label('Question 3')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull()
                            ->placeholder('Ex: Comment définissez-vous votre vision ?'),
                        
                        Forms\Components\RichEditor::make('answer_3')
                            ->label('Réponse 3')
                            ->required()
                            ->columnSpanFull()
                            ->toolbarButtons([
                                'bold',
                                'italic',
                                'bulletList',
                                'orderedList',
                                'undo',
                                'redo',
                            ])
                            ->helperText('La réponse sera divisée en paragraphes automatiquement'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('biography')
                    ->label('Biographie')
                    ->limit(100)
                    ->html()
                    ->wrap(),
                Tables\Columns\TextColumn::make('question_1')
                    ->label('Question 1')
                    ->limit(50),
                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Dernière modification')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->paginated(false);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\EditAboutPage::route('/'),
        ];
    }
    
    public static function canCreate(): bool
    {
        return false;
    }
    
    public static function canDelete($record): bool
    {
        return false;
    }
}
