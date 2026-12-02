<?php

declare(strict_types=1);

require_once __DIR__ . "/../services/ResgateService.php";
require_once __DIR__ . "/../helpers/Response.php";

class ResgateController
{
    private ResgateService $service;

    public function __construct()
    {
        $this->service = new ResgateService();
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
            $this->erro('Erro ao consultar resgates.', 500);
        }
    }

    public function getById(int $id): void
    {
        try {
            $resgate = $this->service->getById($id);
            if ($resgate === null) {
                $this->erro('Resgate não encontrado.', 404);
                return;
            }

            Response::json(['status' => 'success', 'dados' => $resgate], 200);
        } catch (InvalidArgumentException $e) {
            $this->erro($e->getMessage(), 400);
        } catch (Throwable $e) {
            $this->erro('Erro ao consultar resgate.', 500);
        }
    }

    public function post(): void
    {
        try {
            $dados = $this->service->post($this->getJsonBody());
            Response::json([
                'status' => 'success',
                'message' => 'Cupom resgatado com sucesso.',
                'dados' => $dados,
            ], 201);
        } catch (InvalidArgumentException $e) {
            $this->erro($e->getMessage(), 400);
        } catch (DomainException $e) {
            $this->erro($e->getMessage(), 409);
        } catch (Throwable $e) {
            $this->erro('Erro ao cadastrar resgate.', 500);
        }
    }

    public function put(int $id): void
    {
        try {
            if (!$this->service->put($id, $this->getJsonBody())) {
                $this->erro('Resgate não encontrado.', 404);
                return;
            }

            Response::json(['status' => 'success', 'message' => 'Resgate atualizado com sucesso.'], 200);
        } catch (InvalidArgumentException $e) {
            $this->erro($e->getMessage(), 400);
        } catch (DomainException $e) {
            $this->erro($e->getMessage(), 409);
        } catch (Throwable $e) {
            $this->erro('Erro ao atualizar resgate.', 500);
        }
    }

    public function delete(int $id): void
    {
        try {
            if (!$this->service->delete($id)) {
                $this->erro('Resgate não encontrado.', 404);
                return;
            }

            Response::json(['status' => 'success', 'message' => 'Resgate excluído com sucesso.'], 200);
        } catch (InvalidArgumentException $e) {
            $this->erro($e->getMessage(), 400);
        } catch (Throwable $e) {
            $this->erro('Erro ao excluir resgate.', 500);
        }
    }

    private function getJsonBody(): ?array
    {
        $body = file_get_contents('php://input');
        if ($body === false || trim($body) === '') {
            return null;
        }
        $data = json_decode($body, true);

        return (json_last_error() === JSON_ERROR_NONE && is_array($data)) ? $data : null;
    }

    private function erro(string $mensagem, int $codigo): void
    {
        Response::json(['status' => 'error', 'message' => $mensagem], $codigo);
    }
}
