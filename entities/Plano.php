<?php

declare(strict_types=1);

class Plano
{
    public ?int $ID_PLANO = null;
    public string $NOME = '';
    public ?string $DESCRICAO = null;
    public float|string|null $PRECO = null;
    public int|string|null $DURACAO = null;
    public string $STATUS = 'Ativo';
}
