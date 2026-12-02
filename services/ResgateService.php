<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/ResgateRepository.php";

class ResgateService
{
    private ResgateRepository $repository;

    public function __construct()
    {
        $this->repository = new ResgateRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById($id): ?Resgate
    {
        return $this->repository->getById($this->validarId($id, 'ID inválido.'));
    }

    public function post(?array $data): array
    {
        if ($data === null) {
            throw new InvalidArgumentException('Corpo JSON inválido.');
        }

        $normalized = array_change_key_case($data, CASE_LOWER);

        $mensagem = 'id_usuario e id_cupom válidos são obrigatórios.';
        $idUsuario = $this->validarId($normalized['id_usuario'] ?? null, $mensagem);
        $idCupom = $this->validarId($normalized['id_cupom'] ?? null, $mensagem);
        $dataResgate = array_key_exists('data_resgate', $normalized) && $normalized['data_resgate'] !== null
            ? $this->validarData($normalized['data_resgate'])
            : null;

        try {
            return [
                'id_resgate' => $this->repository->post($idUsuario, $idCupom, $dataResgate),
                'id_usuario' => $idUsuario,
                'id_cupom' => $idCupom,
            ];
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Usuário ou cupom informado não existe ou resgate duplicado.');
            }
            throw $e;
        }
    }

    public function put($id, ?array $data): bool
    {
        $id = $this->validarId($id, 'Informe um id válido na URL.');

        if ($data === null) {
            throw new InvalidArgumentException('Corpo JSON inválido.');
        }

        $normalized = array_change_key_case($data, CASE_LOWER);
        $campos = [];

        foreach (['id_usuario', 'id_cupom'] as $campo) {
            if (array_key_exists($campo, $normalized)) {
                $campos[$campo] = $this->validarId($normalized[$campo], $campo . ' inválido.');
            }
        }

        if (array_key_exists('data_resgate', $normalized) && $normalized['data_resgate'] !== null) {
            $campos['data_resgate'] = $this->validarData($normalized['data_resgate']);
        }

        if (array_key_exists('status', $normalized) && $normalized['status'] !== null) {
            $campos['status'] = trim((string)$normalized['status']);
        }

        if (array_key_exists('data_uso', $normalized)) {
            $campos['data_uso'] = $normalized['data_uso'] !== null
                ? $this->validarData($normalized['data_uso'])
                : null;
        }

        if ($campos === []) {
            throw new InvalidArgumentException('Informe ao menos um campo para atualizar.');
        }

        try {
            return $this->repository->put($id, $campos);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Usuário ou cupom informado não existe.');
            }
            throw $e;
        }
    }

    public function delete($id): bool
    {
        return $this->repository->delete($this->validarId($id, 'Informe um id válido na URL.'));
    }

    private function validarId($valor, string $mensagem): int
    {
        $id = is_int($valor) || is_string($valor)
            ? filter_var($valor, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]])
            : false;

        if ($id === false) {
            throw new InvalidArgumentException($mensagem);
        }

        return $id;
    }

    private function validarData($valor): string
    {
        if (!is_string($valor) || strpos($valor, "\0") !== false) {
            throw new InvalidArgumentException('Data inválida.');
        }

        $data = date_create_from_format('Y-m-d H:i:s', $valor);
        if ($data === false || $data->format('Y-m-d H:i:s') !== $valor) {
            throw new InvalidArgumentException('A data deve estar no formato YYYY-MM-DD HH:MM:SS.');
        }

        return $valor;
    }
}
