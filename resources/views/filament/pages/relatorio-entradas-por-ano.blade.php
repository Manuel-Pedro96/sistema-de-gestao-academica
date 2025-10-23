<x-filament::page>
    <div class="space-y-6">
        <div class="text-center">
            <h1 class="text-xl font-bold text-gray-800">Relatório de Entradas por Ano Letivo</h1>
            <p class="text-sm text-gray-500">Visualize o total de estudantes confirmados em cada ano letivo</p>
        </div>

        {{-- 🔹 Renderiza a tabela do Filament --}}
        {{ $this->table }}

        {{-- 🔹 Resumo estatístico (somatório geral) --}}
        @php
            $totalGeral = $this->getTableQuery()->sum('total_estudantes');
        @endphp

        <div class="mt-6 p-4 bg-gray-50 border border-gray-200 rounded-lg">
            <h2 class="text-lg font-semibold text-gray-700 mb-2">Resumo Estatístico</h2>
            <p class="text-gray-600">
                <strong>Total Geral de Estudantes Confirmados:</strong> {{ number_format($totalGeral, 0, ',', '.') }}
            </p>
        </div>
    </div>
</x-filament::page>
