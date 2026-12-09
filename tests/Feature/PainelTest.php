<?php

use App\Enums\UserRole;
use App\Filament\Pages\ManageGeneralSettings;
use App\Filament\Pages\ManageHomeSettings;
use App\Filament\Resources\Activities\ActivityResource;
use App\Filament\Resources\Categories\CategoryResource;
use App\Filament\Resources\Pages\PageResource;
use App\Filament\Resources\Posts\PostResource;
use App\Filament\Resources\Redirects\RedirectResource;
use App\Filament\Resources\Slides\Pages\ManageSlides;
use App\Filament\Resources\Slides\SlideResource;
use App\Filament\Resources\TeamMembers\Pages\ManageTeamMembers;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Filament\Resources\Users\UserResource;
use App\Models\Page;
use App\Models\Post;
use App\Models\TeamMember;
use App\Models\User;
use App\Settings\GeneralSettings;
use Filament\Actions\CreateAction;
use Illuminate\Http\UploadedFile;

use function Pest\Livewire\livewire;

function admin(): User
{
    return User::query()->where('email', 'admin@teste.test')->firstOrFail();
}

function editor(): User
{
    return User::factory()->create(['role' => UserRole::Editor]);
}

it('abre todas as telas do painel para o administrador', function (): void {
    $this->actingAs(admin());

    $page = Page::query()->where('slug', 'aposentadoria-rural')->firstOrFail();
    $post = Post::factory()->create();

    $urls = [
        '/painel',
        ManageHomeSettings::getUrl(),
        ManageGeneralSettings::getUrl(),
        SlideResource::getUrl(),
        PageResource::getUrl(),
        PageResource::getUrl('create'),
        PageResource::getUrl('edit', ['record' => $page]),
        TeamMemberResource::getUrl(),
        PostResource::getUrl(),
        PostResource::getUrl('create'),
        PostResource::getUrl('edit', ['record' => $post]),
        CategoryResource::getUrl(),
        RedirectResource::getUrl(),
        UserResource::getUrl(),
        ActivityResource::getUrl(),
        '/painel/profile',
    ];

    foreach ($urls as $url) {
        $this->get($url)->assertOk();
    }
});

it('impede o editor de gerenciar usuários, configurações, redirecionamentos e log', function (): void {
    $this->actingAs(editor());

    $this->get(PostResource::getUrl())->assertOk();
    $this->get(PageResource::getUrl())->assertOk();
    $this->get(ManageHomeSettings::getUrl())->assertOk();

    $this->get(UserResource::getUrl())->assertForbidden();
    $this->get(ManageGeneralSettings::getUrl())->assertForbidden();
    $this->get(RedirectResource::getUrl())->assertForbidden();
    $this->get(ActivityResource::getUrl())->assertForbidden();
});

it('salva as configurações gerais guardando só dígitos no WhatsApp', function (): void {
    $this->actingAs(admin());

    livewire(ManageGeneralSettings::class)
        ->fillForm(['whatsapp_principal' => '+55 (17) 99719-0692', 'horario' => 'Segunda a sexta, das 9h às 18h'])
        ->call('save')
        ->assertHasNoFormErrors();

    $settings = app(GeneralSettings::class);
    expect($settings->whatsapp_principal)->toBe('5517997190692');
});

it('aceita só imagens no upload de foto da equipe', function (): void {
    $this->actingAs(admin());

    livewire(ManageTeamMembers::class)
        ->callAction(CreateAction::class, data: [
            'name' => 'Dra. Teste',
            'photo' => [UploadedFile::fake()->create('shell.php', 10, 'application/x-php')],
        ])
        ->assertHasFormErrors(['photo']);

    expect(TeamMember::query()->where('name', 'Dra. Teste')->exists())->toBeFalse();
});

it('cria slide pelo painel', function (): void {
    $this->actingAs(admin());

    livewire(ManageSlides::class)
        ->callAction(CreateAction::class, data: [
            'title' => 'Slide de teste',
            'illustration' => 'livro',
            'whatsapp_message' => 'Olá!',
            'is_active' => true,
        ])
        ->assertHasNoFormErrors();

    $this->assertDatabaseHas('slides', ['title' => 'Slide de teste']);
});
