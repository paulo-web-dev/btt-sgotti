<div class="max-w-4xl">
    @if (filled($data['titulo'] ?? null))
        <x-site.section-heading :title="$data['titulo']" />
    @endif
    <div class="mt-8 overflow-x-auto rounded-lg ring-1 ring-marinho/15">
        <table class="w-full min-w-[28rem] border-collapse bg-white text-left text-lg">
            @if (! empty($data['cabecalho']))
                <thead class="bg-marinho text-white">
                    <tr>
                        @foreach ((array) $data['cabecalho'] as $coluna)
                            <th scope="col" class="px-5 py-4 font-semibold">{{ is_array($coluna) ? ($coluna['texto'] ?? '') : $coluna }}</th>
                        @endforeach
                    </tr>
                </thead>
            @endif
            <tbody>
                @foreach ((array) ($data['linhas'] ?? []) as $linha)
                    <tr class="border-t border-marinho/10 odd:bg-white even:bg-marfim/60">
                        @foreach (array_values((array) ($linha['celulas'] ?? [])) as $celula)
                            @if ($loop->first)
                                <th scope="row" class="px-5 py-4 font-semibold text-marinho">{{ is_array($celula) ? ($celula['texto'] ?? '') : $celula }}</th>
                            @else
                                <td class="px-5 py-4">{{ is_array($celula) ? ($celula['texto'] ?? '') : $celula }}</td>
                            @endif
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if (filled($data['nota'] ?? null))
        <p class="mt-6 text-lg">{{ $data['nota'] }}</p>
    @endif
</div>
