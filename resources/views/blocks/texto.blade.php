<div>
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    <div class="conteudo-rico {{ filled($data['titulo'] ?? null) ? 'mt-8' : '' }}">
        {!! \App\Support\HtmlSanitizer::clean($data['conteudo'] ?? '') !!}
    </div>
</div>
