<?php

declare(strict_types=1);

require_once __DIR__ . "/../repositories/UsuarioRepository.php";

class UsuarioService
{
    private UsuarioRepository $repository;

    public function __construct()
    {
        $this->repository = new UsuarioRepository();
    }

    public function getAll(): array
    {
        return $this->repository->getAll();
    }

    public function getById(int $id): array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('ID de usuário inválido.');
        }

        $usuario = $this->repository->getById($id);

        if (!$usuario) {
            throw new RuntimeException('Usuário não encontrado.', 404);
        }

        return $usuario;
    }

    public function getBySearch(string $search): array
    {
        $termo = trim($search);

        if ($termo === '') {
            return $this->repository->getAll();
        }

        return $this->repository->getBySearch($termo);
    }

    public function post(array $data): int
    {
        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = trim((string)($normalized['NOME'] ?? ''));
        $cpf = preg_replace('/\D/', '', (string)($normalized['CPF'] ?? ''));
        $email = strtolower(trim((string)($normalized['EMAIL'] ?? '')));
        $senha = (string)($normalized['SENHA'] ?? '');
        $telefone = preg_replace('/\D/', '', (string)($normalized['TELEFONE'] ?? ''));

        if ($nome === '') {
            throw new InvalidArgumentException('Campo NOME é obrigatório.');
        }

        if ($cpf === '' || strlen($cpf) !== 11) {
            throw new InvalidArgumentException('Campo CPF é obrigatório e deve conter 11 dígitos.');
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Campo EMAIL é inválido.');
        }

        if (strlen($senha) < 6) {
            throw new InvalidArgumentException('Campo SENHA deve ter pelo menos 6 caracteres.');
        }

        if ($this->cpfJaExiste($cpf)) {
            throw new DomainException('CPF já está cadastrado em outro usuário.');
        }

        $payload = [
            'NOME' => $nome,
            'CPF' => $cpf,
            'EMAIL' => $email,
            'SENHA' => password_hash($senha, PASSWORD_DEFAULT),
            'TELEFONE' => $telefone,
            'DATA_CADASTRO' => $normalized['DATA_CADASTRO'] ?? date('Y-m-d H:i:s'),
            'STATUS' => strtoupper(trim((string)($normalized['STATUS'] ?? 'ATIVO'))) ?: 'ATIVO',
        ];

        try {
            return $this->repository->post($payload);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe um usuário cadastrado com este CPF ou E-mail.');
            }
            throw $e;
        }
    }

    public function put(int $id, array $data): bool
    {
        $existente = $this->getById($id);
        $normalized = array_change_key_case($data, CASE_UPPER);

        $nome = trim((string)($normalized['NOME'] ?? ''));
        $cpf = preg_replace('/\D/', '', (string)($normalized['CPF'] ?? ''));
        $email = strtolower(trim((string)($normalized['EMAIL'] ?? $existente['EMAIL'] ?? '')));
        $telefone = preg_replace('/\D/', '', (string)($normalized['TELEFONE'] ?? $existente['TELEFONE'] ?? ''));
        $status = strtoupper(trim((string)($normalized['STATUS'] ?? $existente['STATUS'] ?? 'ATIVO'))) ?: 'ATIVO';

        if ($nome === '') {
            throw new InvalidArgumentException('Campo NOME é obrigatório.');
        }

        if ($cpf === '' || strlen($cpf) !== 11) {
            throw new InvalidArgumentException('Campo CPF é obrigatório e deve conter 11 dígitos.');
        }

        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Campo EMAIL é inválido.');
        }

        if ($this->cpfJaExiste($cpf, $id)) {
            throw new DomainException('CPF já está cadastrado em outro usuário.');
        }

        $payload = [
            'NOME' => $nome,
            'CPF' => $cpf,
            'EMAIL' => $email,
            'TELEFONE' => $telefone,
            'STATUS' => $status,
        ];

        if (!empty($normalized['SENHA'])) {
            $novaSenha = (string)$normalized['SENHA'];
            if (strlen($novaSenha) < 6) {
                throw new InvalidArgumentException('A nova SENHA deve ter pelo menos 6 caracteres.');
            }
            $payload['SENHA'] = password_hash($novaSenha, PASSWORD_DEFAULT);
        }

        try {
            return $this->repository->put($id, $payload);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Já existe um usuário cadastrado com este CPF ou E-mail.');
            }
            throw $e;
        }
    }

    public function delete(int $id): bool
    {
        $this->getById($id);

        try {
            return $this->repository->delete($id);
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                throw new DomainException('Não é possível excluir um usuário vinculado a outros registros.');
            }
            throw $e;
        }
    }

    private function cpfJaExiste(string $cpfLimpo, ?int $ignorarId = null): bool
    {
        $resultados = $this->repository->getBySearch($cpfLimpo);

        foreach ($resultados as $usuario) {
            $cpfBanco = preg_replace('/\D/', '', (string)($usuario['CPF'] ?? ''));
            $idBanco = (int)($usuario['ID_USUARIO'] ?? 0);

            if ($cpfBanco === $cpfLimpo && ($ignorarId === null || $idBanco !== $ignorarId)) {
                return true;
            }
        }

        return false;
    }
}
