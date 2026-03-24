<?php

namespace App\Traits;

use Illuminate\Validation\ValidationException;

/**
 * Trait ParcelableModel
 * 
 * Fornece funcionalidade de parcelas para modelos de recorrências.
 * Autocalcula valor_parcela baseado em total / qtd_parcelas.
 */
trait ParcelableModel
{
    /**
     * Calcula e retorna o valor por parcela.
     * Deve ser usado antes de salvar o modelo.
     * 
     * @return float|null
     */
    public function calcularValorParcela(): ?float
    {
        if (!$this->total || !$this->qtd_parcelas) {
            return null;
        }

        $total = (float) $this->total;
        $qtd = (int) $this->qtd_parcelas;

        if ($qtd <= 0) {
            return null;
        }

        return round($total / $qtd, 2);
    }

    /**
     * Define o valor de parcela automaticamente.
     * Chamado antes de salvar via evento.
     * 
     * @return void
     */
    public function atualizarValorParcela(): void
    {
        $this->valor_parcela = $this->calcularValorParcela();
    }

    /**
     * Descrição legível das parcelas.
     * Ex: "3x de R$ 100,00"
     * 
     * @return string
     */
    public function descricaoParcelas(): string
    {
        if (!$this->qtd_parcelas || $this->qtd_parcelas <= 1) {
            return 'Sem parcelamento';
        }

        $valor = number_format((float) $this->valor_parcela, 2, ',', '.');
        return "{$this->qtd_parcelas}x de R$ {$valor}";
    }

    /**
     * Retorna o total formatado.
     * 
     * @return string
     */
    public function totalFormatado(): string
    {
        return 'R$ ' . number_format((float) $this->total, 2, ',', '.');
    }

    /**
     * Retorna valor da parcela formatado.
     * 
     * @return string
     */
    public function valorParcelaFormatado(): string
    {
        return 'R$ ' . number_format((float) $this->valor_parcela, 2, ',', '.');
    }

    /**
     * Validação: qtd_parcelas deve ser >= 1
     * 
     * @throws ValidationException
     */
    protected function validarQtdParcelas(): void
    {
        if ($this->qtd_parcelas && $this->qtd_parcelas < 1) {
            throw ValidationException::withMessages([
                'qtd_parcelas' => 'A quantidade de parcelas deve ser no mínimo 1.',
            ]);
        }
    }
}
