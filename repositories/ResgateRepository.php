<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Database.php";
require_once __DIR__ . "/../entities/Resgate.php";

class ResgateRepository
{
    private PDO $conn;

    private const SELECT_RESGATES = '
        SELECT ID_RESGATE, DATA_RESGATE, STATUS, DATA_USO, CODIGO,
               FK_USUARIOS_ID_USUARIO AS ID_USUARIO, FK_CUPONS_ID_CUPOM AS ID_CUPOM
        FROM RESGATE_CUPONS
    ';

    public function __construct()
    {
        $this->conn = Database::getConnection();
    }

    public function getAll(): array
    {
        $stmt = $this->conn->query(self::SELECT_RESGATES . ' ORDER BY ID_RESGATE DESC');

        return $stmt->fetchAll(PDO::FETCH_CLASS, Resgate::class);
    }

    public function getById(int $id): ?Resgate
    {
        $stmt = $this->conn->prepare(self::SELECT_RESGATES . ' WHERE ID_RESGATE = ?');
        $stmt->execute([$id]);
        $resgate = $stmt->fetchObject(Resgate::class);

        return $resgate === false ? null : $resgate;
    }

    public function post(int $idUsuario, int $idCupom, ?string $dataResgate): int
    {
        $stmt = $this->conn->prepare(
            'INSERT INTO RESGATE_CUPONS (FK_USUARIOS_ID_USUARIO, FK_CUPONS_ID_CUPOM, DATA_RESGATE)
             VALUES (?, ?, COALESCE(?, CURRENT_TIMESTAMP))'
        );
        $stmt->execute([$idUsuario, $idCupom, $dataResgate]);

        return (int)$this->conn->lastInsertId();
    }

    public function put(int $id, array $data): bool
    {
        $colunas = [
            'id_usuario' => 'FK_USUARIOS_ID_USUARIO',
            'id_cupom' => 'FK_CUPONS_ID_CUPOM',
            'data_resgate' => 'DATA_RESGATE',
            'status' => 'STATUS',
            'data_uso' => 'DATA_USO',
        ];
        $campos = [];
        $parametros = [];

        foreach ($colunas as $campo => $coluna) {
            if (array_key_exists($campo, $data)) {
                $campos[] = $coluna . ' = ?';
                $parametros[] = $data[$campo];
            }
        }

        if ($campos === []) {
            return false;
        }

        $parametros[] = $id;
        $stmt = $this->conn->prepare(
            'UPDATE RESGATE_CUPONS SET ' . implode(', ', $campos) . ' WHERE ID_RESGATE = ?'
        );
        $stmt->execute($parametros);

        return $stmt->rowCount() > 0 || $this->getById($id) !== null;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->conn->prepare('DELETE FROM RESGATE_CUPONS WHERE ID_RESGATE = ?');
        $stmt->execute([$id]);

        return $stmt->rowCount() > 0;
    }
}
