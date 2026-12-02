<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/AssinaturaRepository.php";

class AssinaturaService
{
    private AssinaturaRepository $repository;

    public function __construct()
    {
        $this->repository = new AssinaturaRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de assinatura inválido.');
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

    public function post(?array $data): int
    {
        if (!is_array($data)) {
            throw new InvalidArgumentException('Nenhum dado JSON válido foi enviado.');
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $fkPlano = filter_var($normalized['FK_PLANOS_ID_PLANO'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        if ($fkPlano === false) {
            throw new InvalidArgumentException('O campo FK_PLANOS_ID_PLANO é obrigatório e deve ser um ID válido.');
        }

        $dataInicio = $this->nullableTrim($normalized, 'DATA_INICIO');
        $dataFim = $this->nullableTrim($normalized, 'DATA_FIM');
        $status = $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo';

        try {
            return $this->repository->post([
                'DATA_INICIO' => $dataInicio,
                'DATA_FIM' => $dataFim,
                'STATUS' => $status,
                'FK_PLANOS_ID_PLANO' => $fkPlano,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Plano informado não existe ou viola restrição do banco.');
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
            throw new RuntimeException('Assinatura não encontrada.', 404);
        }

        $normalized = array_change_key_case($data, CASE_UPPER);

        $fkPlano = filter_var($normalized['FK_PLANOS_ID_PLANO'] ?? null, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1]
        ]);
        if ($fkPlano === false) {
            throw new InvalidArgumentException('O campo FK_PLANOS_ID_PLANO é obrigatório e deve ser um ID válido.');
        }

        $dataInicio = $this->nullableTrim($normalized, 'DATA_INICIO');
        $dataFim = $this->nullableTrim($normalized, 'DATA_FIM');
        $status = $this->nullableTrim($normalized, 'STATUS') ?? 'Ativo';

        try {
            return $this->repository->put($id, [
                'DATA_INICIO' => $dataInicio,
                'DATA_FIM' => $dataFim,
                'STATUS' => $status,
                'FK_PLANOS_ID_PLANO' => $fkPlano,
            ]);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Plano informado não existe ou viola restrição do banco.');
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
                throw new DomainException('Não é possível excluir uma assinatura vinculada a outros registros.');
            }
            throw $e;
        }
    }
}
