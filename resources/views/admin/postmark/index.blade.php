@extends('layouts.main')

@section('title', 'Postmark')

@section('content')
<section class="py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="mb-0">@include('layouts.cabecalho', ['titulo' => 'Teste Postmark', 'rota' => 'admin.index'])</h1>
    </div>

    <div class="card p-3 mb-3">
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">From configurado</label>
                <input type="text" class="form-control" value="{{ $fromAddress ?: 'Nao configurado' }}" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Destinatario padrao</label>
                <input type="text" class="form-control" value="{{ $defaultRecipient ?: 'Nao configurado' }}" disabled>
            </div>
            <div class="col-md-4">
                <label class="form-label">Message Stream</label>
                <input type="text" class="form-control" value="{{ $messageStream ?: 'Nao configurado' }}" disabled>
            </div>
        </div>
    </div>

    <form action="{{ route('admin.postmark.send-test') }}" method="post" class="card p-3">
        @csrf
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label">Remetente (From)</label>
                <input type="email" name="from_email" value="{{ old('from_email', $fromAddress) }}" class="form-control" placeholder="remetente@seu-dominio.com">
                <small class="text-muted">Precisa estar validado no Postmark.</small>
            </div>
            <div class="col-md-5">
                <label class="form-label">Enviar para</label>
                <input type="email" name="to_email" value="{{ old('to_email', $defaultRecipient) }}" class="form-control" placeholder="destinatario@example.com">
                <small class="text-muted">Se vazio, usa POSTMARK_TO_ADDRESS.</small>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Enviar email de teste</button>
            </div>
        </div>
    </form>
</section>
@endsection
