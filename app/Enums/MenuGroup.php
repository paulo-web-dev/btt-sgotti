<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * Grupo do submenu "Áreas de Atuação" em que uma página aparece.
 */
enum MenuGroup: string implements HasLabel
{
    case Servidores = 'servidores';
    case Previdenciario = 'previdenciario';
    case Institucional = 'institucional';

    public function getLabel(): string
    {
        return match ($this) {
            self::Servidores => 'Servidores Públicos',
            self::Previdenciario => 'Previdenciário (INSS)',
            self::Institucional => 'Institucional (fora do submenu)',
        };
    }
}
