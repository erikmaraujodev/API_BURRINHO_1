<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";

class UsuarioRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "
            SELECT
                ID_USUARIO,
                NOME,
                CPF,
                EMAIL,
                TELEFONE,
                DATA_CADASTRO,
                STATUS
            FROM
                USUARIOS
            ORDER BY
                ID_USUARIO DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "
            SELECT
                ID_USUARIO,
                NOME,
                CPF,
                EMAIL,
                TELEFONE,
                DATA_CADASTRO,
                STATUS
            FROM
                USUARIOS
            WHERE
                ID_USUARIO = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        return $user !== false ? $user : null;
    }

    public function getBySearch(string $search): array
    {
        $escapedSearch = str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search);
        $likeTerm = '%' . $escapedSearch . '%';

        $sql = "
            SELECT
                ID_USUARIO,
                NOME,
                CPF,
                EMAIL,
                TELEFONE,
                DATA_CADASTRO,
                STATUS
            FROM
                USUARIOS
            WHERE
                NOME LIKE :SEARCH ESCAPE '\\\\'
                OR CPF LIKE :SEARCH ESCAPE '\\\\'
                OR EMAIL LIKE :SEARCH ESCAPE '\\\\'
                OR TELEFONE LIKE :SEARCH ESCAPE '\\\\'
                OR DATA_CADASTRO LIKE :SEARCH ESCAPE '\\\\'
                OR STATUS LIKE :SEARCH ESCAPE '\\\\'
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':SEARCH', $likeTerm, PDO::PARAM_STR);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function post(array $data): int
    {
        $sql = "
            INSERT INTO USUARIOS (
                NOME,
                CPF,
                EMAIL,
                SENHA,
                TELEFONE,
                DATA_CADASTRO,
                STATUS
            ) VALUES (
                :NOME,
                :CPF,
                :EMAIL,
                :SENHA,
                :TELEFONE,
                :DATA_CADASTRO,
                :STATUS
            )
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':CPF', $data['CPF'], PDO::PARAM_STR);
        $stmt->bindValue(':EMAIL', $data['EMAIL'], PDO::PARAM_STR);
        $stmt->bindValue(':SENHA', $data['SENHA'], PDO::PARAM_STR);
        $stmt->bindValue(':TELEFONE', $data['TELEFONE'], PDO::PARAM_STR);
        $stmt->bindValue(':DATA_CADASTRO', $data['DATA_CADASTRO'] ?? date('Y-m-d H:i:s'), PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'] ?? 'ATIVO', PDO::PARAM_STR);
        $stmt->execute();

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $atualizaSenha = !empty($data['SENHA']);

        $sql = "
            UPDATE USUARIOS SET
                NOME = :NOME,
                CPF = :CPF,
                EMAIL = :EMAIL,
                " . ($atualizaSenha ? "SENHA = :SENHA," : "") . "
                TELEFONE = :TELEFONE,
                STATUS = :STATUS
            WHERE
                ID_USUARIO = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':CPF', $data['CPF'], PDO::PARAM_STR);
        $stmt->bindValue(':EMAIL', $data['EMAIL'], PDO::PARAM_STR);
        if ($atualizaSenha) {
            $stmt->bindValue(':SENHA', $data['SENHA'], PDO::PARAM_STR);
        }
        $stmt->bindValue(':TELEFONE', $data['TELEFONE'], PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM
                USUARIOS
            WHERE
                ID_USUARIO = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
