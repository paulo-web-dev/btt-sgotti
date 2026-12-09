<?php

namespace App\Filament\Resources\Pages;

use App\Enums\MenuGroup;
use App\Filament\Resources\Pages\Pages\CreatePage;
use App\Filament\Resources\Pages\Pages\EditPage;
use App\Filament\Resources\Pages\Pages\ListPages;
use App\Filament\Support\PageBlocks;
use App\Models\Page;
use App\Models\Slide;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Callout;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\NotIn;
use UnitEnum;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static ?string $slug = 'paginas';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-duplicate';

    protected static string|UnitEnum|null $navigationGroup = 'Site';

    protected static ?int $navigationSort = 2;

    protected static ?string $modelLabel = 'página';

    protected static ?string $pluralModelLabel = 'páginas';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Callout::make('Revisão pendente')
                    ->description(fn (?Page $record): ?string => $record?->review_note)
                    ->warning()
                    ->visible(fn (?Page $record): bool => filled($record?->review_note))
                    ->columnSpanFull(),

                Tabs::make()
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Conteúdo')
                            ->icon('heroicon-o-pencil-square')
                            ->schema([
                                Grid::make(2)->schema([
                                    TextInput::make('title')
                                        ->label('Título (H1)')
                                        ->required()
                                        ->maxLength(200)
                                        ->live(onBlur: true)
                                        ->afterStateUpdated(function (?string $state, Set $set, string $operation): void {
                                            if ($operation === 'create') {
                                                $set('slug', Str::slug((string) $state));
                                            }
                                        }),
                                    TextInput::make('slug')
                                        ->label('Endereço (URL)')
                                        ->prefix(url('/').'/')
                                        ->required()
                                        ->maxLength(120)
                                        ->alphaDash()
                                        ->rule(new NotIn(Page::RESERVED_SLUGS))
                                        ->unique(ignoreRecord: true)
                                        ->helperText('Mudar o endereço de uma página publicada quebra links já divulgados: crie um redirecionamento.'),
                                    TextInput::make('eyebrow')->label('Selo (texto pequeno acima do título)')->maxLength(150),
                                    TextInput::make('menu_label')->label('Nome curto no menu')->maxLength(80),
                                ]),
                                Textarea::make('intro')->label('Introdução')->rows(4),
                                Select::make('illustration')
                                    ->label('Ilustração do topo (sem foto)')
                                    ->options(Slide::ILLUSTRATIONS)
                                    ->placeholder('Nenhuma')
                                    ->helperText('Aparece só quando a página não tem foto do topo.'),
                                PageBlocks::builder(),
                            ]),
                        Tab::make('WhatsApp e faixa final')
                            ->icon('heroicon-o-chat-bubble-left-right')
                            ->schema([
                                TextInput::make('cta_label')
                                    ->label('Texto do botão de WhatsApp')
                                    ->helperText('Aparece no topo e na faixa final. Deixe vazio para não exibir a faixa.')
                                    ->maxLength(120),
                                Textarea::make('whatsapp_message')
                                    ->label('Mensagem pronta do WhatsApp')
                                    ->helperText('Vazio = mensagem padrão das configurações.')
                                    ->rows(2)
                                    ->maxLength(500),
                                TextInput::make('cta_title')
                                    ->label('Título da faixa final (opcional)')
                                    ->helperText('Vazio = título da seção de contato da página inicial.')
                                    ->maxLength(200),
                            ]),
                        Tab::make('Imagens')
                            ->icon('heroicon-o-photo')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('hero_image')
                                    ->label('Foto do topo (opcional)')
                                    ->collection('hero_image')
                                    ->image()
                                    ->imageEditor()
                                    ->maxSize(8192)
                                    ->imageEditorAspectRatioOptions(['4:3'])
                                    ->helperText('Aparece à direita do título, com moldura dourada. Use fotos reais, sem clichês.'),
                                TextInput::make('hero_image_alt')
                                    ->label('Descrição da foto (texto alternativo)')
                                    ->requiredWith('hero_image')
                                    ->maxLength(200),
                                SpatieMediaLibraryFileUpload::make('cta_background')
                                    ->label('Foto de fundo da faixa final (opcional)')
                                    ->collection('cta_background')
                                    ->image()
                                    ->maxSize(8192)
                                    ->helperText('Decorativa: recebe sobreposição azul-marinho a 85%, por isso não precisa de descrição.'),
                                SpatieMediaLibraryFileUpload::make('og_image')
                                    ->label('Imagem de compartilhamento (redes sociais)')
                                    ->collection('og_image')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatioOptions(['1.91:1'])
                                    ->maxSize(8192),
                            ]),
                        Tab::make('SEO e menu')
                            ->icon('heroicon-o-magnifying-glass')
                            ->schema([
                                TextInput::make('seo_title')
                                    ->label('Título para o Google')
                                    ->helperText('Aparece como "Título | Betete e Sgotti Advogados". Ideal até 60 caracteres.')
                                    ->maxLength(120),
                                Textarea::make('seo_description')
                                    ->label('Descrição para o Google')
                                    ->helperText('Ideal entre 120 e 160 caracteres.')
                                    ->rows(3)
                                    ->maxLength(320),
                                Grid::make(3)->schema([
                                    Select::make('menu_group')
                                        ->label('Grupo no menu "Áreas de Atuação"')
                                        ->options(MenuGroup::class)
                                        ->placeholder('Fora do menu'),
                                    TextInput::make('sort')->label('Ordem')->numeric()->default(0),
                                    Toggle::make('is_published')->label('Publicada')->default(true)->inline(false),
                                ]),
                                Textarea::make('review_note')
                                    ->label('Nota interna de revisão')
                                    ->helperText('Não aparece no site. Apague quando o escritório aprovar o texto.')
                                    ->rows(2),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('sort')
            ->reorderable('sort')
            ->columns([
                TextColumn::make('title')->label('Título')->searchable()->wrap()
                    ->description(fn (Page $record): string => '/'.$record->slug),
                TextColumn::make('menu_group')->label('Menu')->badge(),
                IconColumn::make('review_note')
                    ->label('Revisar')
                    ->icon(fn (?string $state): ?string => filled($state) ? 'heroicon-o-exclamation-triangle' : null)
                    ->color('warning')
                    ->tooltip(fn (Page $record): ?string => $record->review_note),
                IconColumn::make('is_published')->label('Publicada')->boolean(),
                TextColumn::make('updated_at')->label('Atualizada')->since()->sortable(),
            ])
            ->filters([
                SelectFilter::make('menu_group')->label('Menu')->options(MenuGroup::class),
            ])
            ->recordActions([
                Action::make('ver')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Page $record): string => $record->url())
                    ->openUrlInNewTab(),
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'create' => CreatePage::route('/create'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
