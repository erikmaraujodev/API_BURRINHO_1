<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";

class PlanoRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM planos ORDER BY ID_PLANO DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM planos WHERE ID_PLANO = :ID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function existsById(int $id): bool
    {
        $sql = "SELECT 1 FROM planos WHERE ID_PLANO = :ID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function post(array $data): int
    {
        $sql = "
            INSERT INTO planos (NOME, DESCRICAO, PRECO, DURACAO, STATUS)
            VALUES (:NOME, :DESCRICAO, :PRECO, :DURACAO, :STATUS)
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':PRECO', $data['PRECO'], is_null($data['PRECO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DURACAO', $data['DURACAO'], is_null($data['DURACAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->execute();

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $sql = "
            UPDATE planos SET
                NOME = :NOME,
                DESCRICAO = :DESCRICAO,
                PRECO = :PRECO,
                DURACAO = :DURACAO,
                STATUS = :STATUS
            WHERE
                ID_PLANO = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':PRECO', $data['PRECO'], is_null($data['PRECO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DURACAO', $data['DURACAO'], is_null($data['DURACAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function delete(int $id): int
    {
        $sql = "DELETE FROM planos WHERE ID_PLANO = :ID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount();
    }
}
