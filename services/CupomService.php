<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/CupomRepository.php";

class CupomService
{
    private CupomRepository $repository;

    public function __construct()
    {
        $this->repository = new CupomRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de cupom inválido.');
        }

        return $this->repository->getById($id);
    }

    private function nullableTrim(array $normalized, string $key): ?string
    {
        if (!isset($normalized[$key])) {
            return null;
        }
        $val = trim((string)$normalized[$key]);
        return $val !== '' ? $val : null;
    }

    private function normalizeDecimal(?string $valor, string $campo): ?string
    {
        if ($valor === null) {
            return null;
        }
        if (strpos($valor, ',') !== false) {
            $valor = str_replace('.', '', $valor);
            $valor = str_replace(',', '.', $valor);
        }
        if (!is_numeric($valor)) {
            throw new InvalidArgumentException("O campo {$campo} é inválido.");
        }
        return $valor;
    }

    public function post(?array $data): int
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado.');
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $titulo = isset($normalized['TITULO']) ? trim((string)$normalized['TITULO']) : '';
        if ($titulo === '') {
            throw new InvalidArgumentException('O campo TITULO é obrigatório.');
        }

        $fkLoja = null;
        if (isset($normalized['FK_LOJAS_ID_LOJA']) && trim((string)$normalized['FK_LOJAS_ID_LOJA']) !== '') {
            $validLoja = filter_var($normalized['FK_LOJAS_ID_LOJA'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1]
            ]);
            if ($validLoja === false) {
                throw new InvalidArgumentException('O campo FK_LOJAS_ID_LOJA deve ser um ID válido.');
            }
            $fkLoja = $validLoja;
        }

        $payload = [
            'TITULO' => $titulo,
            'DESCRICAO' => $this->nullableTrim($normalized, 'DESCRICAO'),
            'TIPO_DESCONTO' => $this->nullableTrim($normalized, 'TIPO_DESCONTO'),
            'VALOR_DESCONTO' => $this->normalizeDecimal($this->nullableTrim($normalized, 'VALOR_DESCONTO'), 'VALOR_DESCONTO'),
            'VALOR_MINIMO' => $this->normalizeDecimal($this->nullableTrim($normalized, 'VALOR_MINIMO'), 'VALOR_MINIMO'),
            'DATA_INICIO' => $this->nullableTrim($normalized, 'DATA_INICIO'),
            'DATA_FIM' => $this->nullableTrim($normalized, 'DATA_FIM'),
            'STATUS' => $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo',
            'FK_LOJAS_ID_LOJA' => $fkLoja,
        ];

        try {
            return $this->repository->post($payload);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Loja informada não existe ou viola restrição do banco.');
            }
            throw $e;
        }
    }

    public function put(int $id, ?array $data): bool
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado.');
        }

        if (!$this->repository->existsById($id)) {
            throw new RuntimeException('Cupom não encontrado.', 404);
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $titulo = isset($normalized['TITULO']) ? trim((string)$normalized['TITULO']) : '';
        if ($titulo === '') {
            throw new InvalidArgumentException('O campo TITULO é obrigatório.');
        }

        $fkLoja = null;
        if (isset($normalized['FK_LOJAS_ID_LOJA']) && trim((string)$normalized['FK_LOJAS_ID_LOJA']) !== '') {
            $validLoja = filter_var($normalized['FK_LOJAS_ID_LOJA'], FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1]
            ]);
            if ($validLoja === false) {
                throw new InvalidArgumentException('O campo FK_LOJAS_ID_LOJA deve ser um ID válido.');
            }
            $fkLoja = $validLoja;
        }

        $payload = [
            'TITULO' => $titulo,
            'DESCRICAO' => $this->nullableTrim($normalized, 'DESCRICAO'),
            'TIPO_DESCONTO' => $this->nullableTrim($normalized, 'TIPO_DESCONTO'),
            'VALOR_DESCONTO' => $this->normalizeDecimal($this->nullableTrim($normalized, 'VALOR_DESCONTO'), 'VALOR_DESCONTO'),
            'VALOR_MINIMO' => $this->normalizeDecimal($this->nullableTrim($normalized, 'VALOR_MINIMO'), 'VALOR_MINIMO'),
            'DATA_INICIO' => $this->nullableTrim($normalized, 'DATA_INICIO'),
            'DATA_FIM' => $this->nullableTrim($normalized, 'DATA_FIM'),
            'STATUS' => $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo',
            'FK_LOJAS_ID_LOJA' => $fkLoja,
        ];

        try {
            return $this->repository->put($id, $payload);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Loja informada não existe ou viola restrição do banco.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        try {
            return $this->repository->delete($id);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Não é possível excluir um cupom vinculado a resgates.');
            }
            throw $e;
        }
    }
}
