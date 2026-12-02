<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/PlanoRepository.php";

class PlanoService
{
    private PlanoRepository $repository;

    public function __construct()
    {
        $this->repository = new PlanoRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?array
    {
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

    private function normalizePreco(?string $preco): ?string
    {
        if ($preco === null) {
            return null;
        }
        if (strpos($preco, ',') !== false) {
            $preco = str_replace('.', '', $preco);
            $preco = str_replace(',', '.', $preco);
        }
        return $preco;
    }

    public function post(?array $data): int
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado.');
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = isset($normalized['NOME']) ? trim((string)$normalized['NOME']) : '';
        $descricao = $this->nullableTrim($normalized, 'DESCRICAO');
        $preco = $this->normalizePreco($this->nullableTrim($normalized, 'PRECO'));
        $duracao = $this->nullableTrim($normalized, 'DURACAO');
        $status = $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo';

        if ($nome === '') {
            throw new InvalidArgumentException('O campo NOME é obrigatório.');
        }

        if ($preco !== null && (!is_numeric($preco) || (float)$preco < 0)) {
            throw new InvalidArgumentException('O campo PRECO é inválido.');
        }

        try {
            return $this->repository->post([
                'NOME' => $nome,
                'DESCRICAO' => $descricao,
                'PRECO' => $preco,
                'DURACAO' => $duracao,
                'STATUS' => $status,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe um plano com este dado único.');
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
            throw new RuntimeException('Plano não encontrado.', 404);
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = isset($normalized['NOME']) ? trim((string)$normalized['NOME']) : '';
        $descricao = $this->nullableTrim($normalized, 'DESCRICAO');
        $preco = $this->normalizePreco($this->nullableTrim($normalized, 'PRECO'));
        $duracao = $this->nullableTrim($normalized, 'DURACAO');
        $status = $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo';

        if ($nome === '') {
            throw new InvalidArgumentException('O campo NOME é obrigatório.');
        }

        if ($preco !== null && (!is_numeric($preco) || (float)$preco < 0)) {
            throw new InvalidArgumentException('O campo PRECO é inválido.');
        }

        try {
            return $this->repository->put($id, [
                'NOME' => $nome,
                'DESCRICAO' => $descricao,
                'PRECO' => $preco,
                'DURACAO' => $duracao,
                'STATUS' => $status,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe um plano com este dado único.');
            }
            throw $e;
        }
    }

    public function delete(int $id): int
    {
        try {
            return $this->repository->delete($id);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Não é possível excluir um plano vinculado a outros registros.');
            }
            throw $e;
        }
    }
}
