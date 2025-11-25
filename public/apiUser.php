<?php

require_once __DIR__ . '/../controllers/UserController.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$controller = new UserController();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'cadastrar':
        $controller->cadastrar();
        break;
    
    case 'atualizar':
        $controller->atualizar();
        break;
    
    case 'excluir':
        $controller->excluir();
        break;
    
    case 'consultar-cep':
        $controller->consultarCep();
        break;
    
    case 'listar':
        $controller->listar();
        break;
    
    case 'buscar':
        $controller->buscar();
        break;
    
    default:
        http_response_code(404);
        echo json_encode([
            'erro' => true, 
            'mensagem' => 'Ação não encontrada',
            'acoes_disponiveis' => ['cadastrar', 'atualizar', 'excluir', 'consultar-cep', 'listar', 'buscar']
        ]);
        break;
}