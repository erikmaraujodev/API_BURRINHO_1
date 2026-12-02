<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/CupomService.php";
require_once __DIR__ . "/../helpers/Response.php";

class CupomController
{
    private CupomService $service;

    public function __construct()
    {
        $this->service = new CupomService();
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
                'message' => 'Erro ao consultar cupons.'
            ], 500);
        }
    }

    public function getById(int $id): void
    {
        try {
            $cupom = $this->service->getById($id);

            if ($cupom === null) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Cupom não encontrado.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'dados' => $cupom
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao consultar cupom.'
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
                'message' => 'Cupom criado com sucesso.',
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
                'message' => 'Erro ao criar cupom.'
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
                'message' => 'Cupom atualizado com sucesso.'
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
                'message' => 'Erro ao atualizar cupom.'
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
                    'message' => 'Cupom não encontrado.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'message' => 'Cupom removido com sucesso.'
            ], 200);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao remover cupom.'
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
