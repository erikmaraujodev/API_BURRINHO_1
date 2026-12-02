<?php

declare(strict_types=1);

require_once __DIR__ . "/../config/Cors.php";
require_once __DIR__ . "/../helpers/Response.php";
require_once __DIR__ . "/../controllers/AssinaturaController.php";

Cors::handle();
$method = Cors::getMethod();
$controller = new AssinaturaController();

switch ($method) {
    case 'GET':
        if (isset($_GET['id']) && is_numeric($_GET['id']) && (int)$_GET['id'] > 0) {
            $controller->getById((int)trim($_GET['id']));
        } else {
            $controller->getAll();
        }
        break;

    case 'POST':
        $controller->post();
        break;

    case 'PUT':
        if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
            Response::json([
                'status' => 'error',
                'message' => 'ID não informado para atualização.'
            ], 400);
            break;
        }
        $controller->put((int)trim($_GET['id']));
        break;

    case 'DELETE':
        if (!isset($_GET['id']) || !is_numeric($_GET['id']) || (int)$_GET['id'] <= 0) {
            Response::json([
                'status' => 'error',
                'message' => 'ID não informado para exclusão.'
            ], 400);
            break;
        }
        $controller->delete((int)trim($_GET['id']));
        break;

    default:
        Response::json([
            'status' => 'error',
            'message' => 'Método não permitido.'
        ], 405);
        break;
}
