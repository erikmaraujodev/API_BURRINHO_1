<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";

class AssinaturaRepository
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
                ID_ASSINATURA,
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_PLANOS_ID_PLANO
            FROM ASSINATURAS
            ORDER BY ID_ASSINATURA DESC
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getById(int $id): ?array
    {
        $sql = "
            SELECT
                ID_ASSINATURA,
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_PLANOS_ID_PLANO
            FROM ASSINATURAS
            WHERE ID_ASSINATURA = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        return $row ?: null;
    }

    public function existsById(int $id): bool
    {
        $sql = "SELECT 1 FROM ASSINATURAS WHERE ID_ASSINATURA = :ID LIMIT 1";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchColumn() !== false;
    }

    public function post(array $data): int
    {
        $sql = "
            INSERT INTO ASSINATURAS
            (
                DATA_INICIO,
                DATA_FIM,
                STATUS,
                FK_PLANOS_ID_PLANO
            )
            VALUES
            (
                :DATA_INICIO,
                :DATA_FIM,
                :STATUS,
                :FK_PLANO
            )
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':DATA_INICIO', $data['DATA_INICIO'], is_null($data['DATA_INICIO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_FIM', $data['DATA_FIM'], is_null($data['DATA_FIM']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->bindValue(':FK_PLANO', (int)$data['FK_PLANOS_ID_PLANO'], PDO::PARAM_INT);

        $stmt->execute();

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $sql = "
            UPDATE ASSINATURAS SET
                DATA_INICIO = :DATA_INICIO,
                DATA_FIM = :DATA_FIM,
                STATUS = :STATUS,
                FK_PLANOS_ID_PLANO = :FK_PLANO
            WHERE ID_ASSINATURA = :ID
        ";

        $stmt = $this->conn->prepare($sql);

        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->bindValue(':DATA_INICIO', $data['DATA_INICIO'], is_null($data['DATA_INICIO']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':DATA_FIM', $data['DATA_FIM'], is_null($data['DATA_FIM']) ? PDO::PARAM_NULL : PDO::PARAM_STR);
        $stmt->bindValue(':STATUS', $data['STATUS'], PDO::PARAM_STR);
        $stmt->bindValue(':FK_PLANO', (int)$data['FK_PLANOS_ID_PLANO'], PDO::PARAM_INT);

        return $stmt->execute();
    }

    public function delete(int $id): bool
    {
        $sql = "
            DELETE FROM ASSINATURAS
            WHERE ID_ASSINATURA = :ID
        ";

        $stmt = $this->conn->prepare($sql);
        $stmt->bindValue(':ID', $id, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
}
