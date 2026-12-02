<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/UsuarioService.php";
require_once __DIR__ . "/../helpers/Response.php";

class UsuarioController
{
    private UsuarioService $service;

    public function __construct(?UsuarioService $service = null)
    {
        $this->service = $service ?? new UsuarioService();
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
                'message' => 'Erro ao buscar usuários.'
            ], 500);
        }
    }
    public function getBySearch(string $search): void
    {
        try {
            $rows = $this->service->getBySearch($search);
            Response::json([
                'status' => 'success',
                'dados' => $rows,
                'total' => count($rows)
            ], 200);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao pesquisar usuários.'
            ], 500);
        }
    }
    public function getById(int $id): void
    {
        try {
            $usuario = $this->service->getById($id);
            Response::json([
                'status' => 'success',
                'dados' => $usuario
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (RuntimeException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao buscar usuário.'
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
                'message' => 'Usuário cadastrado com sucesso!',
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
                'message' => 'Erro ao cadastrar usuário.'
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
                'message' => 'Usuário atualizado com sucesso!'
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (RuntimeException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao atualizar usuário.'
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
                    'message' => 'Usuário não encontrado.'
                ], 404);
                return;
            }
            Response::json([
                'status' => 'success',
                'message' => 'Usuário deletado com sucesso!'
            ], 200);
        } catch (InvalidArgumentException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 400);
        } catch (RuntimeException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 404);
        } catch (DomainException $e) {
            Response::json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 409);
        } catch (Throwable $e) {
            Response::json([
                'status' => 'error',
                'message' => 'Erro ao deletar usuário.'
            ], 500);
        }
    }

    private function getJsonBody(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }
        $json = json_decode($raw, true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($json)) {
            throw new InvalidArgumentException('JSON inválido no corpo da requisição.');
        }
        return $json;
    }
}
