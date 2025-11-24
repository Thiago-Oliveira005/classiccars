<?php
// api.php
// API RESTful Procedural para gerenciamento de veículos com roteamento baseado em Query String.

// 1. Cabeçalhos e Configuração
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

// Inclui o arquivo de conexão (que usa PDO e MySQL)
include_once 'dbconfig.php';

// Trata o preflight OPTIONS (necessário para CORS)
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Inicializa a conexão
$pdo = getDbConnection();

// Obtém o método HTTP e os dados de entrada
$method = $_SERVER['REQUEST_METHOD'];
$data = json_decode(file_get_contents("php://input"), true); // Para POST/PUT

// --- Roteamento baseado na Query String (?resource=veiculos&id=...) ---

// Obtém o recurso da query string (ex: 'veiculos')
$resource = $_GET['resource'] ?? '';

// Obtém o ID da query string (ex: '3')
$id = $_GET['id'] ?? null;

// Inclui as funções CRUD do recurso 'veiculos'
include_once 'veiculos_dao.php';

// Inclui o módulo de rotas que direciona para as funções CRUD
include_once 'routes.php';
?>
