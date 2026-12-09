{{-- Lista de dados de contato (endereço, telefones, e-mail, horário). --}}
<dl class="space-y-5">
    <div class="flex gap-4">
        <dt class="shrink-0"><x-heroicon-o-map-pin class="size-6 text-dourado" aria-hidden="true" /><span class="sr-only">Endereço</span></dt>
        <dd>{{ $site->endereco }}</dd>
    </div>
    @if (filled($site->telefones))
        <div class="flex gap-4">
            <dt class="shrink-0"><x-heroicon-o-phone class="size-6 text-dourado" aria-hidden="true" /><span class="sr-only">Telefone/WhatsApp</span></dt>
            <dd>
                Telefone/WhatsApp:
                <a href="{{ wa() }}" target="_blank" rel="noopener" class="font-medium text-petroleo underline-offset-4 hover:underline">{{ formata_telefone($site->whatsapp_principal) }}</a>
                @if (filled($site->whatsapp_secundario))
                    e
                    <a href="{{ wa(null, $site->whatsapp_secundario) }}" target="_blank" rel="noopener" class="font-medium text-petroleo underline-offset-4 hover:underline">{{ formata_telefone($site->whatsapp_secundario) }}</a>
                @endif
            </dd>
        </div>
    @endif
    <div class="flex gap-4">
        <dt class="shrink-0"><x-heroicon-o-envelope class="size-6 text-dourado" aria-hidden="true" /><span class="sr-only">E-mail</span></dt>
        <dd><a href="mailto:{{ $site->email }}" class="font-medium break-all text-petroleo underline-offset-4 hover:underline">{{ $site->email }}</a></dd>
    </div>
    @if (filled($site->horario))
        <div class="flex gap-4">
            <dt class="shrink-0"><x-heroicon-o-clock class="size-6 text-dourado" aria-hidden="true" /><span class="sr-only">Horário de atendimento</span></dt>
            <dd>{{ $site->horario }}</dd>
        </div>
    @endif
</dl>
