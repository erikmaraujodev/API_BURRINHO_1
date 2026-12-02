<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";

class LojaRepository
{
    private PDO $conn;

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $sql = "SELECT * FROM lojas ORDER BY ID_LOJA DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "SELECT * FROM lojas WHERE ID_LOJA = :ID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function existsById(int $id): bool
    {
        $sql = "SELECT 1 FROM lojas WHERE ID_LOJA = :ID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function post(array $data): int
    {
        $sql = "
            INSERT INTO lojas (
                NOME, DESCRICAO, CATEGORIA, LOGRADOURO, BAIRRO,
                CIDADE, ESTADO, COMPLEMENTO, NUMERO, SITE, STATUS
            ) VALUES (
                :NOME, :DESCRICAO, :CATEGORIA, :LOGRADOURO, :BAIRRO,
                :CIDADE, :ESTADO, :COMPLEMENTO, :NUMERO, :SITE, :STATUS
            )
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':CATEGORIA', $data['CATEGORIA'], is_null($data['CATEGORIA']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':LOGRADOURO', $data['LOGRADOURO'], is_null($data['LOGRADOURO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':BAIRRO', $data['BAIRRO'], is_null($data['BAIRRO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':CIDADE', $data['CIDADE'], is_null($data['CIDADE']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':ESTADO', $data['ESTADO'], is_null($data['ESTADO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':COMPLEMENTO', $data['COMPLEMENTO'], is_null($data['COMPLEMENTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':NUMERO', $data['NUMERO'], is_null($data['NUMERO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':SITE', $data['SITE'], is_null($data['SITE']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->execute();

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $sql = "
            UPDATE lojas SET
                NOME = :NOME,
                DESCRICAO = :DESCRICAO,
                CATEGORIA = :CATEGORIA,
                LOGRADOURO = :LOGRADOURO,
                BAIRRO = :BAIRRO,
                CIDADE = :CIDADE,
                ESTADO = :ESTADO,
                COMPLEMENTO = :COMPLEMENTO,
                NUMERO = :NUMERO,
                SITE = :SITE,
                STATUS = :STATUS
            WHERE
                ID_LOJA = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->bindValue(':NOME', $data['NOME'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':CATEGORIA', $data['CATEGORIA'], is_null($data['CATEGORIA']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':LOGRADOURO', $data['LOGRADOURO'], is_null($data['LOGRADOURO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':BAIRRO', $data['BAIRRO'], is_null($data['BAIRRO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':CIDADE', $data['CIDADE'], is_null($data['CIDADE']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':ESTADO', $data['ESTADO'], is_null($data['ESTADO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':COMPLEMENTO', $data['COMPLEMENTO'], is_null($data['COMPLEMENTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':NUMERO', $data['NUMERO'], is_null($data['NUMERO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':SITE', $data['SITE'], is_null($data['SITE']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);

        return $stmt->execute();
    }

    public function delete(int $id): int
    {
        $sql = "DELETE FROM lojas WHERE ID_LOJA = :ID";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount();
    }
}
