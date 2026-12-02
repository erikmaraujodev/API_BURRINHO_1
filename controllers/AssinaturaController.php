<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/AssinaturaService.php";
require_once __DIR__ . "/../helpers/Response.php";

class AssinaturaController
{
    private AssinaturaService $service;
    public function __construct()
    {
        $this->service = new AssinaturaService();
    }
    public function getAll(): void
    {
        try {
            $rows = $this->service->getAll();

            Response::json([
                'status' => 'success',
                'dados' => $rows,
                'total' => count($rows)
            ], 200);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao consultar assinaturas.'
            ], 500);
        }
    }
    public function getById(int $id): void
    {
        try {
            $assinatura = $this->service->getById($id);
            if ($assinatura === null) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Assinatura não encontrada.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'dados' => $assinatura
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao consultar assinatura.'
            ], 500);
        }
    }

    public function post(): void
    {
        try {
            $data = $this->getJsonBody();
            $id = $this->service->post($data);
            Response::json([
                'status' => 'success',
                'message' => 'Assinatura criada com sucesso.',
                'id_inserido' => $id
            ], 201);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao criar assinatura.'
            ], 500);
        }
    }

    public function put(int $id): void
    {
        try {
            $data = $this->getJsonBody();
            $this->service->put($id, $data);
            Response::json([
                'status' => 'success',
                'message' => 'Assinatura atualizada com sucesso.'
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (RuntimeException $e) {
            $code = $e->getCode() === 404 ? 404 : 400;
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $code);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao atualizar assinatura.'
            ], 500);
        }
    }

    public function delete(int $id): void
    {
        try {
            $deleted = $this->service->delete($id);
            if (!$deleted) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Assinatura não encontrada.'
                ], 404);
                return;
            }
            Response::json([
                'status' => 'success',
                'message' => 'Assinatura removida com sucesso.'
            ], 200);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao remover assinatura.'
            ], 500);
        }
    }

    private function getJsonBody(): ?array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return null;
        }
        $json = json_decode($raw, true);
        return (json_last_error() === JSON_ERROR_NONE && is_array($json)) ? $json : null;
    }
}
