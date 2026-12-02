<?php

declare(strict_types=1);

class Usuario
{
    public ?int $ID_USUARIO = null;
    public string $NOME = '';
    public string $CPF = '';
    public string $EMAIL = '';
    public ?string $TELEFONE = null;
    public ?string $DATA_CADASTRO = null;
    public string $STATUS = 'ATIVO';
}
