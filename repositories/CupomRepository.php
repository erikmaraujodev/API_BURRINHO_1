<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";

class CupomRepository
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
                ID_CUPOM,
                TITULO,
                DESCRICAO,
                TIPO_DESCONTO,
                VALOR_DESCONTO,
                VALOR_MINIMO,
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_LOJAS_ID_LOJA
            FROM CUPONS
            ORDER BY ID_CUPOM DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "
            SELECT
                ID_CUPOM,
                TITULO,
                DESCRICAO,
                TIPO_DESCONTO,
                VALOR_DESCONTO,
                VALOR_MINIMO,
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_LOJAS_ID_LOJA
            FROM CUPONS
            WHERE ID_CUPOM = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        $cupom = $stmt->fetch(PDO::FETCH_ASSOC);

        return $cupom ?: null;
    }

    public function existsById(int $id): bool
    {
        $sql = "SELECT 1 FROM CUPONS WHERE ID_CUPOM = :ID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function post(array $data): int
    {
        $sql = "
            INSERT INTO CUPONS
            (
                TITULO,
                DESCRICAO,
                TIPO_DESCONTO,
                VALOR_DESCONTO,
                VALOR_MINIMO,
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_LOJAS_ID_LOJA
            )
            VALUES
            (
                :TITULO,
                :DESCRICAO,
                :TIPO_DESCONTO,
                :VALOR_DESCONTO,
                :VALOR_MINIMO,
                :DATA_INICIO,
                :DATA_FIM,
                :STATUS,
                :FK_LOJA
            )
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':TITULO', $data['TITULO'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':TIPO_DESCONTO', $data['TIPO_DESCONTO'], is_null($data['TIPO_DESCONTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':VALOR_DESCONTO', $data['VALOR_DESCONTO'], is_null($data['VALOR_DESCONTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':VALOR_MINIMO', $data['VALOR_MINIMO'], is_null($data['VALOR_MINIMO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_INICIO', $data['DATA_INICIO'], is_null($data['DATA_INICIO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_FIM', $data['DATA_FIM'], is_null($data['DATA_FIM']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->bindValue(':FK_LOJA', is_null($data['FK_LOJAS_ID_LOJA']) ? null : (int)$data['FK_LOJAS_ID_LOJA'], is_null($data['FK_LOJAS_ID_LOJA']) ? PDO::PARAM_NULL : PDO::PARAM_INT);

        $stmt->execute();

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $sql = "
            UPDATE CUPONS SET
                TITULO = :TITULO,
                DESCRICAO = :DESCRICAO,
                TIPO_DESCONTO = :TIPO_DESCONTO,
                VALOR_DESCONTO = :VALOR_DESCONTO,
                VALOR_MINIMO = :VALOR_MINIMO,
                DATA_INICIO = :DATA_INICIO,
                DATA_FIM = :DATA_FIM,
                STATUS = :STATUS,
                FK_LOJAS_ID_LOJA = :FK_LOJA
            WHERE ID_CUPOM = :ID
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->bindValue(':TITULO', $data['TITULO'], PDO::PARAM_STR);
        $stmt->bindValue(':DESCRICAO', $data['DESCRICAO'], is_null($data['DESCRICAO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':TIPO_DESCONTO', $data['TIPO_DESCONTO'], is_null($data['TIPO_DESCONTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':VALOR_DESCONTO', $data['VALOR_DESCONTO'], is_null($data['VALOR_DESCONTO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':VALOR_MINIMO', $data['VALOR_MINIMO'], is_null($data['VALOR_MINIMO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_INICIO', $data['DATA_INICIO'], is_null($data['DATA_INICIO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_FIM', $data['DATA_FIM'], is_null($data['DATA_FIM']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->bindValue(':FK_LOJA', is_null($data['FK_LOJAS_ID_LOJA']) ? null : (int)$data['FK_LOJAS_ID_LOJA'], is_null($data['FK_LOJAS_ID_LOJA']) ? PDO::PARAM_NULL : PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM CUPONS
            WHERE ID_CUPOM = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
