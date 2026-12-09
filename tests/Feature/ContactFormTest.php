<?php

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;

function dadosContato(array $overrides = []): array
{
    return array_merge([
        'nome' => 'Maria da Silva',
        'telefone' => '(17) 99999-0000',
        'email' => 'maria@example.com',
        'mensagem' => 'Gostaria de saber sobre aposentadoria rural.',
        'aceite' => '1',
        'site' => '',
    ], $overrides);
}

it('enfileira o e-mail para o endereço do escritório', function (): void {
    Mail::fake();

    $this->post('/contato', dadosContato())
        ->assertRedirect()
        ->assertSessionHas('contact_success');

    Mail::assertQueued(ContactMessage::class, fn (ContactMessage $mail) => $mail->hasTo('betetesgottiadvogados@gmail.com')
        && $mail->hasReplyTo('maria@example.com'));
});

it('valida os campos em português', function (): void {
    Mail::fake();

    $this->from('/contato')->post('/contato', dadosContato(['nome' => '', 'mensagem' => 'curta', 'aceite' => null]))
        ->assertRedirect('/contato')
        ->assertSessionHasErrors(['nome', 'mensagem', 'aceite']);

    $erros = session('errors')->getBag('default');
    expect($erros->first('nome'))->toContain('obrigatória');

    Mail::assertNothingQueued();
});

it('rejeita envio com honeypot preenchido', function (): void {
    Mail::fake();

    $this->post('/contato', dadosContato(['site' => 'http://spam.example']))
        ->assertSessionHasErrors('site');

    Mail::assertNothingQueued();
});

it('limita a 5 envios por minuto', function (): void {
    Mail::fake();

    foreach (range(1, 5) as $i) {
        $this->post('/contato', dadosContato())->assertRedirect();
    }

    $this->post('/contato', dadosContato())->assertTooManyRequests();
});
