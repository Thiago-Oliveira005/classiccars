<?php
// routes.php
// Roteamento principal para a API RESTful baseada em Query String.

$response = array();

// 1. Verifica se o recurso é 'veiculos'
if ($resource !== 'veiculos') {
    http_response_code(404);
    $response = array("message" => "Recurso não encontrado ou ausente. Use ?resource=veiculos");
} else {

    // 2. Roteia com base no método HTTP e na presença do ID
    switch ($method) {

        case 'GET':
            // GET api.php?resource=veiculos
            // GET api.php?resource=veiculos&id=3
            $response = readVeiculos($pdo, $id);
            break;

        case 'POST':
            // POST api.php?resource=veiculos
            if ($id) {
                http_response_code(405);
                $response = array("message" => "POST não deve incluir ID. Use: POST api.php?resource=veiculos");
            } else {
                $response = createVeiculo($pdo, $data);
            }
            break;

        case 'PUT':
            // PUT api.php?resource=veiculos&id=3
            if ($id) {
                $response = updateVeiculo($pdo, $id, $data);
            } else {
                http_response_code(400);
                $response = array("message" => "ID é obrigatório para PUT (ex: ?resource=veiculos&id=123).");
            }
            break;

        case 'DELETE':
            // DELETE api.php?resource=veiculos&id=3
            if ($id) {
                $response = deleteVeiculo($pdo, $id);
            } else {
                http_response_code(400);
                $response = array("message" => "ID é obrigatório para DELETE (ex: ?resource=veiculos&id=123).");
            }
            break;

        default:
            http_response_code(405);
            $response = array("message" => "Método HTTP não permitido.");
            break;
    }
}

// 3. Retorna a resposta como JSON
echo json_encode($response);

?>
