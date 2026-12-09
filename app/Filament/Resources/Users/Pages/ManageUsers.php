<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()
                ->mutateDataUsing(function (array $data): array {
                    // Quem é criado pelo painel recebe senha temporária e troca no primeiro acesso.
                    $data['must_change_password'] = true;
                    $data['is_active'] = true;

                    return $data;
                }),
        ];
    }
}
