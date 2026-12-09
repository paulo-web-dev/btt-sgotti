<?php

namespace App\Filament\Resources\Slides;

use App\Filament\Resources\Slides\Pages\ManageSlides;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class SlideResource extends Resource
{
    protected static ?string $model = Slide::class;

    protected static ?string $slug = 'carrossel';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-presentation-chart-bar';

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'slide';

    protected static ?string $pluralModelLabel = 'carrossel';

    protected static ?string $navigationLabel = 'Carrossel';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                Section::make('Texto')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('eyebrow')->label('Selo (acima do título)')->maxLength(150),
                        TextInput::make('title')->label('Título')->required()->maxLength(200),
                        Textarea::make('subtitle')->label('Subtítulo')->rows(3)->columnSpanFull(),
                    ]),
                Section::make('Botões')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextInput::make('primary_label')->label('Texto do botão principal (dourado)')->maxLength(100),
                        Select::make('page_id')
                            ->label('Página do botão principal')
                            ->relationship('page', 'title')
                            ->searchable()
                            ->preload(),
                        TextInput::make('primary_url')
                            ->label('Ou endereço manual (se não houver página)')
                            ->maxLength(300),
                        Textarea::make('whatsapp_message')
                            ->label('Mensagem pronta do botão "Falar pelo WhatsApp"')
                            ->rows(2)
                            ->maxLength(500),
                    ]),
                Section::make('Visual')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        Select::make('illustration')
                            ->label('Ilustração')
                            ->options(Slide::ILLUSTRATIONS)
                            ->helperText('Usada quando não há foto de fundo.'),
                        SpatieMediaLibraryFileUpload::make('background')
                            ->label('Foto de fundo (substitui a ilustração)')
                            ->collection('background')
                            ->image()
                            ->imageEditor()
                            ->maxSize(8192)
                            ->helperText('Recebe sobreposição azul-marinho a 70%. Ideal: 1920×1080, até 300 KB após otimização.'),
                        TextInput::make('background_alt')
                            ->label('Descrição da foto (texto alternativo)')
                            ->requiredWith('background')
                            ->maxLength(200),
                        Toggle::make('is_active')->label('Ativo')->default(true)->inline(false),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('sort')->label('#')->width('3rem'),
                SpatieMediaLibraryImageColumn::make('background')->label('Foto')->collection('background')->conversion('card')->imageHeight(48)->placeholder('Ilustração'),
                TextColumn::make('title')->label('Título')->wrap()->description(fn (Slide $record): ?string => $record->eyebrow),
                TextColumn::make('page.title')->label('Página')->wrap(),
                ToggleColumn::make('is_active')->label('Ativo'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageSlides::route('/'),
        ];
    }
}
