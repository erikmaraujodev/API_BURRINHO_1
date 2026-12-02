<?php

declare(strict_types=1);

class Cupom
{
    public ?int $ID_CUPOM = null;
    public string $TITULO = '';
    public ?string $DESCRICAO = null;
    public ?string $TIPO_DESCONTO = null;
    public float|string|null $VALOR_DESCONTO = null;
    public float|string|null $VALOR_MINIMO = null;
    public ?string $DATA_INICIO = null;
    public ?string $DATA_FIM = null;
    public string $STATUS = 'Ativo';
    public ?int $FK_LOJAS_ID_LOJA = null;
}
