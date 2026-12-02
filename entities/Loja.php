<?php

declare(strict_types=1);

class Loja
{
    public ?int $ID_LOJA = null;
    public string $NOME = '';
    public ?string $DESCRICAO = null;
    public ?string $CATEGORIA = null;
    public ?string $LOGRADOURO = null;
    public ?string $BAIRRO = null;
    public ?string $CIDADE = null;
    public ?string $ESTADO = null;
    public ?string $COMPLEMENTO = null;
    public ?string $NUMERO = null;
    public ?string $SITE = null;
    public string $STATUS = 'Ativo';
}
