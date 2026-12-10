<?php

namespace App\Filament\Pages;

use App\Models\User;
use App\Settings\GeneralSettings;
use BackedEnum;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Pages\SettingsPage;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use UnitEnum;

class ManageGeneralSettings extends SettingsPage
{
    protected static string $settings = GeneralSettings::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static string|UnitEnum|null $navigationGroup = 'Configurações';

    protected static ?int $navigationSort = 1;

    protected static ?string $navigationLabel = 'Dados do escritório';

    protected static ?string $title = 'Dados do escritório e integrações';

    protected static ?string $slug = 'configuracoes';

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user instanceof User && $user->isAdmin();
    }

    public function form(Schema $schema): Schema
    {
        $digits = fn (?string $state): ?string => filled($state) ? preg_replace('/\D+/', '', $state) : null;

        return $schema
            ->components([
                Section::make('WhatsApp')
                    ->columns(2)
                    ->schema([
                        TextInput::make('whatsapp_principal')
                            ->label('Número principal (com 55 e DDD)')
                            ->placeholder('5517996160692')
                            ->required()
                            ->rule(fn () => function (string $attribute, mixed $value, \Closure $fail): void {
                                if (! preg_match('/^55\d{10,11}$/', (string) preg_replace('/\D+/', '', (string) $value))) {
                                    $fail('Informe o número com 55, DDD e telefone. Ex.: 5517996160692.');
                                }
                            })
                            ->dehydrateStateUsing($digits)
                            ->helperText('Usado em todos os botões de WhatsApp.'),
                        TextInput::make('whatsapp_secundario')
                            ->label('Número secundário (opcional)')
                            ->dehydrateStateUsing($digits),
                        Textarea::make('whatsapp_mensagem_padrao')
                            ->label('Mensagem pronta padrão')
                            ->required()
                            ->rows(2)
                            ->columnSpanFull(),
                    ]),
                Section::make('Contato e endereço')
                    ->columns(2)
                    ->schema([
                        TextInput::make('telefones')->label('Telefones (como devem aparecer)'),
                        TextInput::make('email')->label('E-mail do escritório')->email()->required()
                            ->helperText('Recebe as mensagens do formulário de contato.'),
                        TextInput::make('endereco')->label('Endereço')->required()->columnSpanFull(),
                        TextInput::make('horario')->label('Horário de atendimento')->placeholder('A preencher pelo escritório'),
                        TextInput::make('oab_sociedade')->label('Registro OAB da sociedade (rodapé)'),
                    ]),
                Section::make('Google')
                    ->columns(2)
                    ->schema([
                        TextInput::make('google_reviews_url')->label('Link das avaliações (Google Meu Negócio)')->url(),
                        TextInput::make('maps_link_url')->label('Link "Abrir no Google Maps"')->url(),
                        TextInput::make('maps_embed_url')
                            ->label('Endereço do mapa incorporado (src do iframe)')
                            ->url()
                            ->rule('starts_with:https://www.google.com/maps/')
                            ->columnSpanFull(),
                        TextInput::make('ga4_id')
                            ->label('Google Analytics 4 (ID de medição)')
                            ->placeholder('G-XXXXXXXXXX')
                            ->regex('/^G-[A-Z0-9]+$/')
                            ->helperText('Só carrega depois que o visitante aceitar cookies de estatística.'),
                        Textarea::make('reviews_widget_html')
                            ->label('Código do widget de avaliações (Trustindex)')
                            ->rows(4)
                            ->columnSpanFull()
                            ->notRegex('/<\/?\s*template/i')
                            ->validationMessages(['not_regex' => 'O código não pode conter a tag <template>.'])
                            ->helperText('Cole o código fornecido pelo Trustindex. Só carrega após o consentimento de cookies. Nunca cole avaliações escritas à mão.'),
                    ]),
                Section::make('SEO padrão')
                    ->schema([
                        TextInput::make('seo_title_padrao')->label('Título padrão')->required()->maxLength(120),
                        Textarea::make('seo_description_padrao')->label('Descrição padrão')->required()->rows(2)->maxLength(320),
                    ]),
            ]);
    }
}
