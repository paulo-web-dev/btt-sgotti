<?php

namespace App\Filament\Resources\Redirects;

use App\Filament\Resources\Redirects\Pages\ManageRedirects;
use App\Models\Redirect;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;

    protected static ?string $slug = 'redirecionamentos';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-arrow-uturn-right';

    protected static string|UnitEnum|null $navigationGroup = 'Configurações';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'redirecionamento';

    protected static ?string $pluralModelLabel = 'redirecionamentos';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('from_path')
                    ->label('Endereço antigo')
                    ->placeholder('/noticia/12')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->dehydrateStateUsing(fn (string $state): string => Redirect::normalizePath($state)),
                TextInput::make('to_path')
                    ->label('Novo endereço')
                    ->placeholder('/conteudos/titulo-do-artigo')
                    ->required()
                    ->maxLength(255),
                Select::make('status_code')
                    ->label('Tipo')
                    ->options([301 => '301 (permanente)', 302 => '302 (temporário)'])
                    ->default(301)
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('from_path')
            ->columns([
                TextColumn::make('from_path')->label('De')->searchable(),
                TextColumn::make('to_path')->label('Para')->searchable(),
                TextColumn::make('status_code')->label('Tipo'),
                TextColumn::make('hits')->label('Acessos')->sortable(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageRedirects::route('/'),
        ];
    }
}
