<?php

namespace App\Filament\Resources\Posts;

use App\Enums\PostStatus;
use App\Filament\Resources\Posts\Pages\CreatePost;
use App\Filament\Resources\Posts\Pages\EditPost;
use App\Filament\Resources\Posts\Pages\ListPosts;
use App\Models\Post;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use UnitEnum;

class PostResource extends Resource
{
    protected static ?string $model = Post::class;

    protected static ?string $slug = 'conteudos';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'Conteúdos';

    protected static ?int $navigationSort = 1;

    protected static ?string $modelLabel = 'conteúdo';

    protected static ?string $pluralModelLabel = 'conteúdos';

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->columns(3)
            ->components([
                Group::make()
                    ->columnSpan(2)
                    ->schema([
                        Section::make()->schema([
                            TextInput::make('title')->label('Título')->required()->maxLength(200),
                            TextInput::make('slug')
                                ->label('Endereço (URL)')
                                ->prefix(url('/conteudos').'/')
                                ->alphaDash()
                                ->maxLength(200)
                                ->unique(ignoreRecord: true)
                                ->helperText('Vazio = gerado a partir do título.'),
                            Textarea::make('excerpt')
                                ->label('Resumo')
                                ->rows(2)
                                ->maxLength(300)
                                ->helperText('Vazio = primeiros 160 caracteres do texto.'),
                            RichEditor::make('body')
                                ->label('Texto')
                                ->required()
                                ->toolbarButtons([
                                    ['bold', 'italic', 'underline', 'link'],
                                    ['h2', 'h3'],
                                    ['bulletList', 'orderedList', 'blockquote'],
                                    ['undo', 'redo'],
                                ])
                                ->helperText('Tom informativo (Provimento 205/2021 da OAB): sem promessa de resultado, preços ou superlativos.'),
                        ]),
                        Section::make('SEO')
                            ->collapsed()
                            ->schema([
                                TextInput::make('seo_title')->label('Título para o Google')->maxLength(120),
                                Textarea::make('seo_description')->label('Descrição para o Google')->rows(2)->maxLength(320),
                            ]),
                    ]),
                Group::make()
                    ->columnSpan(1)
                    ->schema([
                        Section::make('Publicação')->schema([
                            Select::make('status')
                                ->label('Situação')
                                ->options(PostStatus::class)
                                ->default(PostStatus::Draft)
                                ->required(),
                            DateTimePicker::make('published_at')
                                ->label('Data de publicação')
                                ->seconds(false)
                                ->helperText('Data futura = agendado (aparece no site só a partir dela).'),
                            Select::make('category_id')
                                ->label('Categoria')
                                ->relationship('category', 'name')
                                ->required()
                                ->preload(),
                            Select::make('user_id')
                                ->label('Autor(a)')
                                ->relationship('author', 'name')
                                ->default(fn () => auth()->id())
                                ->required()
                                ->preload(),
                        ]),
                        Section::make('Capa')->schema([
                            SpatieMediaLibraryFileUpload::make('cover')
                                ->hiddenLabel()
                                ->collection('cover')
                                ->image()
                                ->imageEditor()
                                ->imageEditorAspectRatioOptions(['16:9'])
                                ->imageAspectRatio('16:9')
                                ->automaticallyCropImagesToAspectRatio()
                                ->maxSize(8192),
                            TextInput::make('cover_alt')
                                ->label('Descrição da imagem (texto alternativo)')
                                ->requiredWith('cover')
                                ->maxLength(200),
                        ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('published_at', 'desc')
            ->columns([
                SpatieMediaLibraryImageColumn::make('cover')->label('Capa')->collection('cover')->conversion('thumb'),
                TextColumn::make('title')->label('Título')->searchable()->wrap()->limit(80),
                TextColumn::make('category.name')->label('Categoria')->badge()->color('gray'),
                TextColumn::make('status')->label('Situação')->badge(),
                TextColumn::make('published_at')->label('Publicação')->dateTime('d/m/Y H:i')->sortable(),
            ])
            ->filters([
                SelectFilter::make('category_id')->label('Categoria')->relationship('category', 'name'),
                SelectFilter::make('status')->label('Situação')->options(PostStatus::class),
                TrashedFilter::make(),
            ])
            ->recordActions([
                Action::make('ver')
                    ->label('Ver')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Post $record): string => route('posts.show', $record))
                    ->openUrlInNewTab()
                    ->visible(fn (Post $record): bool => $record->status === PostStatus::Published && ! $record->trashed()),
                EditAction::make(),
                DeleteAction::make(),
                RestoreAction::make(),
                ForceDeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPosts::route('/'),
            'create' => CreatePost::route('/create'),
            'edit' => EditPost::route('/{record}/edit'),
        ];
    }

    /**
     * @return Builder<Model>
     */
    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
