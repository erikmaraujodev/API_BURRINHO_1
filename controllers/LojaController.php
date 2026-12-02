<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/LojaService.php";
require_once __DIR__ . "/../helpers/Response.php";

class LojaController
{
    private LojaService $service;

    public function __construct()
    {
        $this->service = new LojaService();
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
                'message' => 'Erro ao consultar lojas.'
            ], 500);
        }
    }

    public function getById(int $id): void
    {
        try {
            $loja = $this->service->getById($id);

            if ($loja === null) {
                Response::json([
                    'status' => 'error',
                    'message' => 'Loja não encontrada.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'dados' => $loja
            ], 200);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao consultar loja.'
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
                'message' => 'Loja cadastrada com sucesso!',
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
                'message' => 'Erro ao cadastrar loja.'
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
                'message' => 'Loja atualizada com sucesso!'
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
                'message' => 'Erro ao atualizar loja.'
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
                    'message' => 'Loja não encontrada.'
                ], 404);
                return;
            }

            Response::json([
                'status' => 'success',
                'message' => 'Loja eliminada com sucesso!'
            ], 200);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao remover loja.'
            ], 500);
        }
    }
}
