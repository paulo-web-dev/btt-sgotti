<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactRequest;
use App\Mail\ContactMessage;
use App\Settings\GeneralSettings;
use App\Settings\HomeSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Throwable;

class ContactController extends Controller
{
    public function show(HomeSettings $home): View
    {
        return view('contact', ['home' => $home]);
    }

    public function send(ContactRequest $request, GeneralSettings $settings): RedirectResponse
    {
        $data = $request->safe()->only(['nome', 'telefone', 'email', 'mensagem']);
        $data['email'] ??= null;

        try {
            Mail::to($settings->email)->queue(new ContactMessage($data));
        } catch (Throwable $exception) {
            Log::error('Falha ao enfileirar mensagem de contato', ['erro' => $exception->getMessage()]);

            return back()->withInput()->with('contact_error', 'Não foi possível enviar a sua mensagem agora. Tente novamente ou fale com a gente pelo WhatsApp.');
        }

        return redirect()->to(route('contact').'#formulario')
            ->with('contact_success', 'Mensagem enviada. Retornaremos o contato em breve.');
    }
}
