<?php

namespace App\Http\Requests;

use App\Support\Turnstile;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class ContactRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $rules = [
            'nome' => ['required', 'string', 'max:120'],
            'telefone' => ['required', 'string', 'max:30', 'regex:/^[0-9()+\-\s.]{8,30}$/'],
            'email' => ['nullable', 'email', 'max:180'],
            'mensagem' => ['required', 'string', 'min:10', 'max:3000'],
            'aceite' => ['accepted'],
            // Honeypot: campo invisível que pessoas não preenchem.
            'site' => ['prohibited'],
        ];

        if (Turnstile::enabled()) {
            $rules['cf-turnstile-response'] = ['required', 'string', function (string $attribute, mixed $value, Closure $fail): void {
                if (! Turnstile::verify((string) $value, $this->ip())) {
                    $fail('Não foi possível confirmar que você não é um robô. Tente novamente.');
                }
            }];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nome' => 'nome',
            'telefone' => 'telefone',
            'email' => 'e-mail',
            'mensagem' => 'mensagem',
            'aceite' => 'ciência da Política de Privacidade',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'aceite.accepted' => 'Para enviar, confirme que leu a Política de Privacidade.',
            'site.prohibited' => 'Não foi possível enviar a mensagem.',
            'telefone.regex' => 'Informe um telefone válido, com DDD.',
            'cf-turnstile-response.required' => 'Confirme a verificação de segurança antes de enviar.',
        ];
    }
}
