<!doctype html>
<html lang="pt-br" itemscope itemtype="https://schema.org/WebSite">
    <head>
        <meta charset="utf-8">       
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <meta name="robots" content="index, follow"/>
        <title>@yield('title', config('app.name'))</title>

    </head>
    <body>
        <main>
            <section class="bgcolor-green-dark">
                <header>
                    <h1 class="fontzero">Menu de Navegação</h1>
                    <p class="text-center link-bgcolor-green-dark font-text-light-extra font-weight-heavy">
                        <a href="{{ route('financeiro.index') }}" >HOME</a>
                        <a href="{{ route('financeiro.open_cash') }}" >ABERTURA</a>
                        <a href="{{ route('financeiro.bills_to_pay') }}" >CONTAS A PAGAR</a>
                        <a href="{{ route('financeiro.bills_to_receive') }}" >CONTAS A RECEBER</a>
                        <a href="{{ route('financeiro.payments_cash') }}" >PAGAMENTO CAIXA</a>
                        <a href="{{ route('financeiro.reports') }}" >RELATÓRIOS</a>
                    </p>
                    <div class="clear"></div>
                </header>
            </section>

            @yield('content')
        </main>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js" integrity="sha256-/xUj+3OJ+4m+2fmb1UIyFQJ/AJ3p9BEtKzQtA2b6b4w=" crossorigin="anonymous"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js" integrity="sha512-ZHeoA2h12aKZFTUl3W4eVfR+LXuBTgV2ycnaEbWciU1larC8vQglIVVJYd0+KYz8yG41GGlc1W3g7lSIB6pF6Q==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-maskmoney/3.0.2/jquery.maskMoney.min.js" integrity="sha512-MC6PvY9uOoJtQ7z3XGcD4xvDfxJ2kH2s3Fp6iDWKjLe1X9b8e8ivXKUuD2U1pjevYV+6GWs8bX2ZUIw7Y6nLbg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
        <script src="{{ asset('js/financeiro.js') }}"></script>
    </body>
</html>
