<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/PlanoService.php";
require_once __DIR__ . "/../helpers/Response.php";

class PlanoController
{
    private PlanoService $service;
    public function __construct()
    {
        $this->service = new PlanoService();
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
                'message' => 'Erro ao consultar planos.'
            ], 500);
        }
    }

    public function getById(int $id): void
    {
        try {
            $plano = $this->service->getById($id);

            if ($plano === null) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Plano não encontrado.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'dados' => $plano
            ], 200);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao consultar plano.'
            ], 500);
        }
    }

    public function post(): void
    {
        try {
            $raw = file_get_contents('php://input');
            $json = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : null;
            $id = $this->service->post(is_array($json) ? $json : null);

            Response::json([
                'status' => 'success',
                'message' => 'Plano cadastrado com sucesso!',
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
                'message' => 'Erro ao cadastrar plano.'
            ], 500);
        }
    }

    public function put(int $id): void
    {
        try {
            $raw = file_get_contents('php://input');
            $json = ($raw !== false && trim($raw) !== '') ? json_decode($raw, true) : null;
            $this->service->put($id, is_array($json) ? $json : null);

            Response::json([
                'status' => 'success',
                'message' => 'Plano atualizado com sucesso!'
            ], 200);
        } catch (RuntimeException $e) {
            $code = $e->getCode() === 404 ? 404 : 400;
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], $code);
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
                'message' => 'Erro ao atualizar plano.'
            ], 500);
        }
    }

    public function delete(int $id): void
    {
        try {
            $deleted = $this->service->delete($id);

            if ($deleted === 0) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Plano não encontrado.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'message' => 'Plano eliminado com sucesso!'
            ], 200);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao remover plano.'
            ], 500);
        }
    }
}
