@props([
    'scrollerId',
    'comandas',
    'badgeClass',
    'label',
    'emptyMessage',
])

<div class="container py-3">
    <div class="row align-items-center g-2">

        <span class="badge {{ $badgeClass }} p-2 fs-5">{{ $label }}</span>

        <div class="col">
            <div class="position-relative">
                <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 start-0 translate-middle-y z-1 rounded-circle shadow"
                        style="width:2.5rem;height:2.5rem;padding:0;"
                        onclick="scrollCarousel('{{ $scrollerId }}', -320)" aria-label="Anterior">
                    <i class="fas fa-chevron-left"></i>
                </button>

                <div id="{{ $scrollerId }}" class="horizontal-scroll d-flex gap-3 overflow-auto px-5" style="scroll-behavior:smooth;">
                    @if ($comandas->isEmpty())
                        <div class="card border border-black flex-shrink-0" style="width: 18rem; height: 18rem;">
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title">Não há ordens de serviço do tipo</h5>
                                <span class="badge {{ $badgeClass }} p-2 fs-6">{{ $label }}</span>
                                <p class="card-text">{{ $emptyMessage }}</p>
                                @can('criar-os')
                                    <a href="{{ route('comandas.create') }}" class="btn btn-primary align-self-end mt-auto">Criar OS</a>
                                @endcan
                            </div>
                        </div>
                    @else
                        @foreach ($comandas as $comanda)
                            <div class="card border border-black flex-shrink-0" style="width: 18rem; height: auto; min-height: 18rem;">
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title">OS #{{ $comanda->id }}</h5>
                                    <h5 class="card-title">Cliente: {{ $comanda->cliente->nome }}</h5>
                                    <span class="badge {{ $badgeClass }} p-2 fs-6">{{ $label }}</span>
                                    <p class="card-text">Telefone: {{ $comanda->cliente->telefone }}</p>
                                    <p class="card-text">Criação do Pedido: {{ $comanda->created_at->format('d/m/Y') }}</p>
                                    <p class="card-text">{{ $comanda->descricao ?? 'Não há descrição para essa OS.' }}</p>
                                    <a href="comandas?search={{ $comanda->id }}" class="btn btn-primary align-self-end mt-auto">
                                        Visualizar OS #{{ $comanda->id }}
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <button class="btn btn-outline-secondary scroll-btn position-absolute top-50 end-0 translate-middle-y z-1 rounded-circle shadow"
                        style="width:2.5rem;height:2.5rem;padding:0;"
                        onclick="scrollCarousel('{{ $scrollerId }}', 320)" aria-label="Próximo">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

    </div>
</div>

@once
<script>
    function scrollCarousel(id, amount) {
        const el = document.getElementById(id);
        if (el) el.scrollBy({ left: amount, behavior: 'smooth' });
    }
</script>
@endonce
