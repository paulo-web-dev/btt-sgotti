<?php

namespace App\Filament\Support;

use App\Support\Icons;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Fieldset;

/**
 * Os 7 tipos de bloco das páginas internas (Builder do Filament).
 * O formato salvo é lido por resources/views/blocks/{tipo}.blade.php.
 */
class PageBlocks
{
    public static function builder(string $name = 'blocks'): Builder
    {
        return Builder::make($name)
            ->label('Blocos da página')
            ->helperText('Os blocos aparecem na ordem abaixo, entre o topo da página e a faixa final de WhatsApp. Arraste para reordenar.')
            ->blocks([
                self::lista(),
                self::tabela(),
                self::cards(),
                self::documentos(),
                self::faq(),
                self::destaque(),
                self::texto(),
            ])
            ->blockNumbers(false)
            ->collapsible()
            ->cloneable()
            ->reorderableWithButtons()
            ->addActionLabel('Adicionar bloco');
    }

    private static function titulo(): TextInput
    {
        return TextInput::make('titulo')->label('Título do bloco')->maxLength(200);
    }

    /**
     * Foto opcional ao lado do bloco (lista, cards, documentos).
     */
    private static function imagemLateral(): Fieldset
    {
        return Fieldset::make('Foto ao lado (opcional)')
            ->columns(3)
            ->schema([
                FileUpload::make('imagem')
                    ->label('Foto')
                    ->image()
                    ->acceptedFileTypes(['image/webp', 'image/jpeg', 'image/png'])
                    ->disk('public')
                    ->directory('paginas/blocos')
                    ->visibility('public')
                    ->maxSize(4096)
                    ->imageEditor()
                    ->imageEditorAspectRatioOptions(['4:3'])
                    ->imageResizeMode('contain')
                    ->imageResizeTargetWidth('1200')
                    ->imageResizeTargetHeight('1200')
                    ->helperText('Recortada em 4:3. Use fotos reais, sem martelo ou balança.'),
                TextInput::make('imagem_alt')
                    ->label('Descrição da foto (texto alternativo)')
                    ->requiredWith('imagem')
                    ->maxLength(200),
                Select::make('posicao_imagem')
                    ->label('Lado da foto')
                    ->options(['direita' => 'Direita', 'esquerda' => 'Esquerda'])
                    ->placeholder('Automático (alterna)'),
            ]);
    }

    private static function intro(): Textarea
    {
        return Textarea::make('intro')->label('Texto acima (opcional)')->rows(2);
    }

    public static function lista(): Block
    {
        return Block::make('lista')
            ->label('Lista com check')
            ->icon('heroicon-o-check-circle')
            ->schema([
                self::titulo(),
                self::intro(),
                Repeater::make('itens')
                    ->label('Itens')
                    ->simple(TextInput::make('texto')->required()->maxLength(400))
                    ->reorderable()
                    ->addActionLabel('Adicionar item'),
                self::imagemLateral(),
            ]);
    }

    public static function tabela(): Block
    {
        return Block::make('tabela')
            ->label('Tabela')
            ->icon('heroicon-o-table-cells')
            ->schema([
                self::titulo(),
                Repeater::make('cabecalho')
                    ->label('Colunas (cabeçalho)')
                    ->simple(TextInput::make('texto')->required()->maxLength(100))
                    ->grid(3)
                    ->addActionLabel('Adicionar coluna'),
                Repeater::make('linhas')
                    ->label('Linhas')
                    ->schema([
                        Repeater::make('celulas')
                            ->label('Células (na ordem das colunas)')
                            ->simple(TextInput::make('texto')->maxLength(200))
                            ->grid(3)
                            ->addActionLabel('Adicionar célula'),
                    ])
                    ->addActionLabel('Adicionar linha'),
                Textarea::make('nota')->label('Texto abaixo da tabela (opcional)')->rows(2),
            ]);
    }

    public static function cards(): Block
    {
        return Block::make('cards')
            ->label('Cards')
            ->icon('heroicon-o-squares-2x2')
            ->schema([
                self::titulo(),
                self::intro(),
                Repeater::make('itens')
                    ->label('Cards')
                    ->schema([
                        TextInput::make('titulo')->label('Título')->required()->maxLength(200),
                        Textarea::make('texto')->label('Texto curto')->rows(2),
                        Select::make('icone')->label('Ícone (opcional)')->options(Icons::OPTIONS)->searchable()
                            ->helperText('Ícone em traço fino, dourado, acima do título.'),
                    ])
                    ->columns(1)
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['titulo'] ?? null)
                    ->addActionLabel('Adicionar card'),
                self::imagemLateral(),
            ]);
    }

    public static function documentos(): Block
    {
        return Block::make('documentos')
            ->label('Documentos')
            ->icon('heroicon-o-document-text')
            ->schema([
                self::titulo(),
                self::intro(),
                Repeater::make('itens')
                    ->label('Documentos')
                    ->simple(TextInput::make('texto')->required()->maxLength(300))
                    ->addActionLabel('Adicionar documento'),
                self::imagemLateral(),
            ]);
    }

    public static function faq(): Block
    {
        return Block::make('faq')
            ->label('Perguntas frequentes')
            ->icon('heroicon-o-question-mark-circle')
            ->schema([
                TextInput::make('titulo')->label('Título do bloco')->default('Perguntas frequentes'),
                Repeater::make('itens')
                    ->label('Perguntas')
                    ->schema([
                        TextInput::make('pergunta')->label('Pergunta')->required()->maxLength(300),
                        Textarea::make('resposta')->label('Resposta')->required()->rows(3),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['pergunta'] ?? null)
                    ->addActionLabel('Adicionar pergunta'),
            ]);
    }

    public static function destaque(): Block
    {
        return Block::make('destaque')
            ->label('Destaque')
            ->icon('heroicon-o-star')
            ->schema([
                Textarea::make('texto')->label('Texto')->required()->rows(3),
                TextInput::make('link_label')->label('Texto do link (opcional)')->maxLength(150),
                TextInput::make('link_url')->label('Endereço do link (ex.: /aposentadoria-hibrida)')->maxLength(300),
            ]);
    }

    public static function texto(): Block
    {
        return Block::make('texto')
            ->label('Texto livre')
            ->icon('heroicon-o-bars-3-bottom-left')
            ->schema([
                self::titulo(),
                RichEditor::make('conteudo')
                    ->label('Conteúdo')
                    ->toolbarButtons([
                        ['bold', 'italic', 'link'],
                        ['h2', 'h3'],
                        ['bulletList', 'orderedList', 'blockquote'],
                        ['undo', 'redo'],
                    ])
                    ->required(),
            ]);
    }
}
