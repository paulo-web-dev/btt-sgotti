<?php

namespace App\Filament\Resources\TeamMembers;

use App\Filament\Resources\TeamMembers\Pages\ManageTeamMembers;
use App\Models\TeamMember;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

class TeamMemberResource extends Resource
{
    protected static ?string $model = TeamMember::class;

    protected static ?string $slug = 'equipe';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 3;

    protected static ?string $modelLabel = 'advogado(a)';

    protected static ?string $pluralModelLabel = 'equipe';

    protected static ?string $navigationLabel = 'Equipe';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(2)
            ->components([
                TextInput::make('name')->label('Nome')->required()->maxLength(150),
                TextInput::make('oab')->label('OAB')->placeholder('OAB/SP 000.000')->maxLength(60),
                Textarea::make('bio')->label('Texto do card')->rows(4)->columnSpanFull(),
                SpatieMediaLibraryFileUpload::make('photo')
                    ->label('Foto (quadrada)')
                    ->collection('photo')
                    ->image()
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['1:1'])
                    ->imageAspectRatio('1:1')
                    ->automaticallyCropImagesToAspectRatio()
                    ->maxSize(8192)
                    ->helperText('Sem foto, o site mostra um avatar com as iniciais. O texto alternativo é o nome.'),
                Toggle::make('is_active')->label('Exibir no site')->default(true)->inline(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')->label('Foto')->collection('photo')->conversion('card')->circular(),
                TextColumn::make('name')->label('Nome')->searchable(),
                TextColumn::make('oab')->label('OAB'),
                ToggleColumn::make('is_active')->label('No site'),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageTeamMembers::route('/'),
        ];
    }
}
