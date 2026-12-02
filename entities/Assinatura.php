<?php

declare(strict_types=1);

class Assinatura
{
    public ?int $ID_ASSINATURA = null;
    public ?string $DATA_INICIO = null;
    public ?string $DATA_FIM = null;
    public string $STATUS = 'Ativo';
    public ?int $FK_PLANOS_ID_PLANO = null;
}
