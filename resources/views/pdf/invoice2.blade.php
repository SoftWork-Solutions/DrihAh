<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RunCode</title>

    <style>
        body {
            margin: 0;

            font-family: Arial, sans-serif;
            background-image: url(img/logoB&Wop.png);

            background-size: 750px;
            background-position: center;

            background-repeat: no-repeat;
            background-color: rgba(0, 0, 0, 0.05);
            padding: 2rem;

            line-height: 1.4;
            overflow-wrap: break-word ;

        }

        .container {
            padding: 5px;
        }

        .titulo {
            text-align: center;
            margin-bottom: 20px;
        }

        .main-content {
            background-color: rgba(255, 255, 255, 0.72);
            height: 80%;
            padding: 15px;
        }

        .row {
            margin-bottom: 15px;
            padding: 5px;
            border-bottom: black 1px solid;
            justify-content: space-between;
        }

        .fw-bold {
            font-weight: bold;
        }

        .final {
            float: right;
        }
        
    </style>

</head>

<body>
    
    <div class="container">

        <div class="titulo">
            <h1>Comanda Id: #{{ $comanda->id }}</h1>
        </div>

        <div class="main-content">

            <div class="row">
                <span class="fw-bold">Comanda #Id {{ $comanda->id }} </span>
                <span class="fw-bold final">Serviço prestado: {{ $comanda->servico->nome }}</span>
            </div>


            <div class="row">
                <span class="fw-bold">Id do CLiente: {{ $comanda->cliente->id }} </span>
                <span class="fw-bold final"> Telefone do Cliente: {{ $comanda->cliente->telefone }}</span>
            </div>

            <div class="row">
                <span class="fw-bold">Nome do Cliente: {{ $comanda->cliente->nome }}</span>
            </div>

            <div class="row">
                <span class="fw-bold">Preço Final: {{ $comanda->preco_final }} </span>
                <span class="fw-bold final"> Sinal pago: {{ $comanda->sinal }}</span>
            </div>

            <div class="row">
                <span class="fw-bold">Tipo de pagamento: {{ $comanda->tipo_pagamento }} </span>
                <span class="fw-bold final">Data do pedido: {{ $comanda->created_at->format('d/m/Y') }}</span>
            </div>

            <div class="row" style="height: 500px; border-bottom: 1px solid black; ">
                <p class="fw-bold">Observações: </p>
                @if ($comanda->descricao)
                <p style="border-bottom: 1px solid black ; overflow-wrap: break-word; font-family: 'Courier New', Courier, monospace;">{{ $comanda->descricao }}</p>
                @else
                <p>Sem observações</p>
                @endif
            </div>
        </div>

    </div>

</body>

</html>