<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/LojaRepository.php";

class LojaService
{
    private LojaRepository $repository;

    public function __construct()
    {
        $this->repository = new LojaRepository();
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

    public function post(?array $data): int
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado no corpo da requisição.');
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = isset($normalized['NOME']) ? trim((string)$normalized['NOME']) : '';
        if ($nome === '') {
            throw new InvalidArgumentException('O campo NOME é obrigatório.');
        }

        $site = $this->nullableTrim($normalized, 'SITE');
        if ($site !== null && !filter_var($site, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('O campo SITE deve ser uma URL válida.');
        }

        try {
            return $this->repository->post([
                'NOME' => $nome,
                'DESCRICAO' => $this->nullableTrim($normalized, 'DESCRICAO'),
                'CATEGORIA' => $this->nullableTrim($normalized, 'CATEGORIA'),
                'LOGRADOURO' => $this->nullableTrim($normalized, 'LOGRADOURO'),
                'BAIRRO' => $this->nullableTrim($normalized, 'BAIRRO'),
                'CIDADE' => $this->nullableTrim($normalized, 'CIDADE'),
                'ESTADO' => $this->nullableTrim($normalized, 'ESTADO'),
                'COMPLEMENTO' => $this->nullableTrim($normalized, 'COMPLEMENTO'),
                'NUMERO' => $this->nullableTrim($normalized, 'NUMERO'),
                'SITE' => $site,
                'STATUS' => $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo',
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe uma loja cadastrada com este dado único.');
            }
            throw $e;
        }
    }

    public function put(int $id, ?array $data): bool
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado no corpo da requisição.');
        }

        if (!$this->repository->existsById($id)) {
            throw new RuntimeException('Loja não encontrada.', 404);
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = isset($normalized['NOME']) ? trim((string)$normalized['NOME']) : '';
        if ($nome === '') {
            throw new InvalidArgumentException('O campo NOME é obrigatório.');
        }

        $site = $this->nullableTrim($normalized, 'SITE');
        if ($site !== null && !filter_var($site, FILTER_VALIDATE_URL)) {
            throw new InvalidArgumentException('O campo SITE deve ser uma URL válida.');
        }

        try {
            return $this->repository->put($id, [
                'NOME' => $nome,
                'DESCRICAO' => $this->nullableTrim($normalized, 'DESCRICAO'),
                'CATEGORIA' => $this->nullableTrim($normalized, 'CATEGORIA'),
                'LOGRADOURO' => $this->nullableTrim($normalized, 'LOGRADOURO'),
                'BAIRRO' => $this->nullableTrim($normalized, 'BAIRRO'),
                'CIDADE' => $this->nullableTrim($normalized, 'CIDADE'),
                'ESTADO' => $this->nullableTrim($normalized, 'ESTADO'),
                'COMPLEMENTO' => $this->nullableTrim($normalized, 'COMPLEMENTO'),
                'NUMERO' => $this->nullableTrim($normalized, 'NUMERO'),
                'SITE' => $site,
                'STATUS' => $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo',
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe uma loja cadastrada com este dado único.');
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
                throw new DomainException('Não é possível excluir uma loja vinculada a outros registros.');
            }
            throw $e;
        }
    }
}
