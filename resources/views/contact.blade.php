<x-layouts.site
    :title="$home->contato_titulo"
    :description="$home->contato_texto.' '.$site->endereco"
    :canonical="route('contact')"
    :json-ld="[\App\Support\JsonLd::breadcrumbs([['Contato', route('contact')]])]"
>
    @if (\App\Support\Turnstile::enabled())
        <x-slot:head>
            <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
        </x-slot:head>
    @endif

    <x-site.page-hero :title="$home->contato_titulo" :intro="$home->contato_texto" breadcrumb="Contato" />

    <section class="bg-white py-16 lg:py-20">
        <div class="container-site grid gap-14 lg:grid-cols-[0.9fr_1.1fr]">
            <div>
                <h2 class="titulo-secao text-2xl! sm:text-3xl!">Dados de contato</h2>
                <span class="linha-dourada"></span>
                <div class="mt-8">
                    <x-site.contact-info />
                </div>
                <a href="{{ wa() }}" target="_blank" rel="noopener" class="btn-primario mt-8">Falar pelo WhatsApp</a>

                @if (filled($site->maps_embed_url))
                    <x-site.map-embed :src="$site->maps_embed_url" :link="$site->maps_link_url" class="mt-10 h-80" />
                @endif
            </div>

            <div id="formulario" class="scroll-mt-28">
                <h2 class="titulo-secao text-2xl! sm:text-3xl!">Envie uma mensagem</h2>
                <span class="linha-dourada"></span>
                <p class="mt-5 text-grafite/90">
                    Os dados informados abaixo são usados somente para responder ao seu contato.
                    Não envie documentos nem informações de saúde por aqui; se forem necessários, pediremos durante o atendimento.
                </p>

                @if (session('contact_success'))
                    <div class="mt-6 flex gap-3 rounded-md border border-petroleo/30 bg-marfim p-4 text-marinho" role="status">
                        <x-heroicon-o-check-circle class="size-6 shrink-0 text-petroleo" aria-hidden="true" />
                        <p>{{ session('contact_success') }}</p>
                    </div>
                @endif

                @if (session('contact_error'))
                    <div class="mt-6 rounded-md border border-red-700/30 bg-red-50 p-4 text-red-900" role="alert">
                        {{ session('contact_error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-md border border-red-700/30 bg-red-50 p-4 text-red-900" role="alert">
                        <p class="font-semibold">Confira os campos abaixo:</p>
                        <ul class="mt-2 list-disc pl-5 text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('contact.send') }}" class="mt-8 space-y-5" novalidate>
                    @csrf

                    <div class="hidden" aria-hidden="true">
                        <label for="site">Não preencha este campo</label>
                        <input type="text" id="site" name="site" tabindex="-1" autocomplete="off">
                    </div>

                    <div>
                        <label for="nome" class="block font-medium text-marinho">Nome <span class="text-red-800" aria-hidden="true">*</span></label>
                        <input type="text" id="nome" name="nome" value="{{ old('nome') }}" required maxlength="120" autocomplete="name"
                               @error('nome') aria-invalid="true" aria-describedby="erro-nome" @enderror
                               class="mt-2 block w-full rounded-md border border-marinho/25 bg-white px-4 py-3 text-base focus:border-petroleo focus:outline-2 focus:outline-dourado">
                        @error('nome') <p id="erro-nome" class="mt-1 text-sm text-red-800">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="telefone" class="block font-medium text-marinho">Telefone/WhatsApp <span class="text-red-800" aria-hidden="true">*</span></label>
                            <input type="tel" id="telefone" name="telefone" value="{{ old('telefone') }}" required maxlength="30" autocomplete="tel" inputmode="tel" placeholder="(17) 99999-9999"
                                   @error('telefone') aria-invalid="true" aria-describedby="erro-telefone" @enderror
                                   class="mt-2 block w-full rounded-md border border-marinho/25 bg-white px-4 py-3 text-base focus:border-petroleo focus:outline-2 focus:outline-dourado">
                            @error('telefone') <p id="erro-telefone" class="mt-1 text-sm text-red-800">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="email" class="block font-medium text-marinho">E-mail <span class="font-normal text-cinza">(opcional)</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" maxlength="180" autocomplete="email"
                                   @error('email') aria-invalid="true" aria-describedby="erro-email" @enderror
                                   class="mt-2 block w-full rounded-md border border-marinho/25 bg-white px-4 py-3 text-base focus:border-petroleo focus:outline-2 focus:outline-dourado">
                            @error('email') <p id="erro-email" class="mt-1 text-sm text-red-800">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label for="mensagem" class="block font-medium text-marinho">Mensagem <span class="text-red-800" aria-hidden="true">*</span></label>
                        <textarea id="mensagem" name="mensagem" rows="6" required minlength="10" maxlength="3000"
                                  @error('mensagem') aria-invalid="true" aria-describedby="erro-mensagem" @enderror
                                  class="mt-2 block w-full rounded-md border border-marinho/25 bg-white px-4 py-3 text-base focus:border-petroleo focus:outline-2 focus:outline-dourado">{{ old('mensagem') }}</textarea>
                        @error('mensagem') <p id="erro-mensagem" class="mt-1 text-sm text-red-800">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="flex items-start gap-3">
                            <input type="checkbox" name="aceite" value="1" required @checked(old('aceite')) class="mt-1 size-5 accent-marinho"
                                   @error('aceite') aria-invalid="true" aria-describedby="erro-aceite" @enderror>
                            <span>Li e estou ciente da <a href="{{ url('/politica-de-privacidade') }}" target="_blank" class="font-medium text-petroleo underline underline-offset-2">Política de Privacidade</a>. <span class="text-red-800" aria-hidden="true">*</span></span>
                        </label>
                        @error('aceite') <p id="erro-aceite" class="mt-1 text-sm text-red-800">{{ $message }}</p> @enderror
                    </div>

                    @if (\App\Support\Turnstile::enabled())
                        <div class="cf-turnstile" data-sitekey="{{ config('site.turnstile.site_key') }}" data-language="pt-br"></div>
                    @endif

                    <button type="submit" class="btn !bg-marinho !text-white hover:!bg-petroleo">Enviar mensagem</button>
                    <p class="text-sm text-cinza"><span aria-hidden="true">*</span> Campos obrigatórios.</p>
                </form>
            </div>
        </div>
    </section>
</x-layouts.site>
