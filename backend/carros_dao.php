<?php
// veiculos_dao.php
// Funções CRUD para o recurso 'veiculos' usando PDO com MySQL

/**
 * CREATE (POST /api.php?resource=veiculos)
 */
function createVeiculo($pdo, $data) {
    if (empty($data['veiculo']) || empty($data['modelo']) || empty($data['ano']) || empty($data['valor'])) {
        http_response_code(400);
        return array("message" => "Dados incompletos: veiculo, modelo, ano e valor são obrigatórios.");
    }

    $sql = "INSERT INTO veiculos (veiculo, modelo, ano, valor) VALUES (?, ?, ?, ?)";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['veiculo'],
            $data['modelo'],
            $data['ano'],
            $data['valor']
        ]);

        $new_id = $pdo->lastInsertId();

        http_response_code(201);
        return array("message" => "Veículo criado com sucesso.", "id" => $new_id);

    } catch (PDOException $e) {
        http_response_code(503);
        return array("message" => "Erro ao criar veículo: " . $e->getMessage());
    }
}


/**
 * READ (GET /api.php?resource=veiculos OU /api.php?resource=veiculos&id=2)
 */
function readVeiculos($pdo, $id) {
    if ($id) {
        // READ ONE
        $sql = "SELECT id, veiculo, modelo, ano, valor FROM veiculos WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);
        $veiculo = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($veiculo) {
            http_response_code(200);
            return $veiculo;
        } else {
            http_response_code(404);
            return array("message" => "Veículo não encontrado.");
        }
    } else {
        // READ ALL
        $sql = "SELECT id, veiculo, modelo, ano, valor FROM veiculos";
        $stmt = $pdo->query($sql);
        $veiculos = $stmt->fetchAll(PDO::FETCH_ASSOC);

        http_response_code(200);
        return $veiculos ?: [];
    }
}


/**
 * UPDATE (PUT /api.php?resource=veiculos&id=2)
 */
function updateVeiculo($pdo, $id, $data) {
    if (!$id || empty($data['veiculo']) || empty($data['modelo']) || empty($data['ano']) || empty($data['valor'])) {
        http_response_code(400);
        return array("message" => "Dados incompletos ou ID ausente.");
    }

    $sql = "UPDATE veiculos SET veiculo = ?, modelo = ?, ano = ?, valor = ? WHERE id = ?";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            $data['veiculo'],
            $data['modelo'],
            $data['ano'],
            $data['valor'],
            $id
        ]);

        if ($stmt->rowCount() > 0) {
            http_response_code(200);
            return array("message" => "Veículo atualizado com sucesso.");
        } else {
            http_response_code(404);
            return array("message" => "Veículo não encontrado ou nenhum dado alterado.");
        }

    } catch (PDOException $e) {
        http_response_code(503);
        return array("message" => "Erro ao atualizar veículo: " . $e->getMessage());
    }
}


/**
 * DELETE (DELETE /api.php?resource=veiculos&id=2)
 */
function deleteVeiculo($pdo, $id) {
    if (!$id) {
        http_response_code(400);
        return array("message" => "ID do veículo é obrigatório para exclusão.");
    }

    $sql = "DELETE FROM veiculos WHERE id = ?";

    try {
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$id]);

        if ($stmt->rowCount() > 0) {
            http_response_code(200);
            return array("message" => "Veículo excluído com sucesso.");
        } else {
            http_response_code(404);
            return array("message" => "Veículo não encontrado.");
        }

    } catch (PDOException $e) {
        http_response_code(503);
        return array("message" => "Erro ao excluir veículo: " . $e->getMessage());
    }
}
?>

