<?php

namespace Database\Seeders;

use App\Models\TeamMember;
use Illuminate\Database\Seeder;

class TeamMemberSeeder extends Seeder
{
    /**
     * Equipe conforme o briefing. A Dra. Ana Carolina fica sem foto (avatar com iniciais)
     * até o escritório enviar uma foto padronizada.
     */
    public function run(): void
    {
        $members = [
            [
                'name' => 'Dra. Bruna C. O. Sgotti',
                'bio' => 'Advogada atuante em Direito Previdenciário e Direito dos Servidores Públicos. Pós-graduada em Direito Previdenciário e em Direito Civil, Processo Civil e Consumidor.',
                'oab' => 'OAB/SP 367.600',
                'photo' => 'bruna.jpeg',
            ],
            [
                'name' => 'Dr. Vinicius T. Betete',
                'bio' => 'Advogado atuante em Direito Previdenciário e Direito dos Servidores Públicos.',
                'oab' => 'OAB/SP 429.974',
                'photo' => 'betete.jpeg',
            ],
            [
                'name' => 'Dra. Ana Carolina Muramatsu',
                'bio' => 'Advogada atuante em Direito Previdenciário e Direito dos Servidores Públicos. Pós-graduada em Direito Médico.',
                'oab' => 'OAB/SP 462.979',
                'photo' => null,
            ],
        ];

        foreach ($members as $index => $data) {
            $member = TeamMember::updateOrCreate(
                ['name' => $data['name']],
                ['bio' => $data['bio'], 'oab' => $data['oab'], 'sort' => $index + 1, 'is_active' => true],
            );

            $photo = $data['photo'] ? database_path('seeders/images/'.$data['photo']) : null;

            if ($photo && is_file($photo) && ! $member->hasMedia('photo')) {
                $member->addMedia($photo)->preservingOriginal()->toMediaCollection('photo');
            }
        }
    }
}
