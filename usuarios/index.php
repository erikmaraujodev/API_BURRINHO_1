<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Cors.php";
require_once __DIR__ . "/../helpers/Response.php";
require_once __DIR__ . "/../controllers/UsuarioController.php";

Cors::handle();
$method = Cors::getMethod();
$controller = new UsuarioController();

function parsePositiveId(?string $rawId): ?int
{
    if ($rawId === null) {
        return null;
    }

    $trimmed = trim($rawId);
    if ($trimmed === '') {
        return null;
    }

    $id = filter_var($trimmed, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 1],
    ]);

    return $id === false ? null : $id;
}

switch ($method) {
    case 'GET':
        if (isset($_GET['id'])) {
            $id = parsePositiveId((string)$_GET['id']);
            if ($id === null) {
                Response::json([
                    'status' => 'error',
                    'message' => 'ID inválido.'
                ], 400);
                break;
            }
            $controller->getById($id);
            break;
        }

        if (isset($_GET['search']) && method_exists($controller, 'getBySearch')) {
            $controller->getBySearch((string)$_GET['search']);
            break;
        }

        $controller->getAll();
        break;

    case 'POST':
        $controller->post();
        break;

    case 'PUT':
        $id = parsePositiveId(isset($_GET['id']) ? (string)$_GET['id'] : null);
        if ($id === null) {
            Response::json([
                'status' => 'error',
                'message' => 'ID inválido ou não informado para atualização.'
            ], 400);
            break;
        }
        $controller->put($id);
        break;

    case 'DELETE':
        $id = parsePositiveId(isset($_GET['id']) ? (string)$_GET['id'] : null);
        if ($id === null) {
            Response::json([
                'status' => 'error',
                'message' => 'ID inválido ou não informado para exclusão.'
            ], 400);
            break;
        }
        $controller->delete($id);
        break;

    default:
        Response::json([
            'status' => 'error',
            'message' => 'Método não permitido.'
        ], 405);
        break;
}
