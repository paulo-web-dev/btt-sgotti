<?php

namespace App\Support;

/**
 * Ícones (Lucide, traço fino) que podem ser escolhidos no painel.
 * Sem balança nem martelo, conforme as orientações visuais do briefing.
 */
class Icons
{
    /** @var array<string, string> */
    public const OPTIONS = [
        'book-open' => 'Livro aberto',
        'graduation-cap' => 'Formatura (educação)',
        'wallet' => 'Carteira',
        'calculator' => 'Calculadora',
        'file-text' => 'Documento',
        'file-search' => 'Análise de documento',
        'file-check' => 'Documento conferido',
        'shield-check' => 'Escudo com check',
        'badge-check' => 'Selo com check',
        'sprout' => 'Broto (campo)',
        'sun' => 'Sol',
        'hand' => 'Mão',
        'heart-handshake' => 'Aperto de mãos',
        'activity' => 'Batimento',
        'bone' => 'Osso',
        'eye' => 'Olho (visão)',
        'ear' => 'Ouvido (audição)',
        'users' => 'Pessoas',
        'landmark' => 'Órgão público',
        'briefcase' => 'Pasta',
        'clock' => 'Relógio',
        'target' => 'Alvo',
        'globe' => 'Globo',
        'map-pin' => 'Localização',
        'message-circle' => 'Conversa',
        'message-square-text' => 'Mensagem',
    ];

    public static function isAllowed(?string $name): bool
    {
        return $name !== null && array_key_exists($name, self::OPTIONS);
    }
}
