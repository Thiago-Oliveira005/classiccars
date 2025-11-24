<?php
// catalogo.php — ClassicCars

/**
 * Busca a lista de veículos da API RESTful.
 */
function fetchVeiculosFromApi(string $api_url): array {
    $veiculos = [];
    $error = null;

    try {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            throw new Exception("Erro cURL: " . curl_error($ch));
        }

        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $data = json_decode($response, true, 512, JSON_UNESCAPED_UNICODE);

        if ($http_code === 200) {
            if (is_array($data) && isset($data[0]['id'])) {
                $veiculos = $data;
            } elseif (empty($data)) {
                $error = "Nenhum veículo cadastrado no estoque.";
            } else {
                $error = "Formato de dados inesperado da API.";
            }
        } else {
            $error_message = $data['message'] ?? "Erro HTTP: $http_code";
            throw new Exception("Falha ao buscar dados: " . $error_message);
        }

    } catch (Exception $e) {
        $error = $e->getMessage();
    }

    return ['veiculos' => $veiculos, 'error' => $error];
}

// URL da API
$api_url = 'http://localhost/classiccars/backend/api.php?resource=veiculos';

// Busca dados
$result = fetchVeiculosFromApi($api_url);
$veiculos = $result['veiculos'];
$error = $result['error'];
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClassicCars - Catálogo</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<header class="cabeçalho">
    <img src="./imagens/LOGO SEM FUNDO BRANCO.png" alt="Logo da empresa" class="Logo" width="150">
    <h1>ClassicCars — O carro dos seus sonhos com o charme do passado.</h1>
</header>

  <nav id="Barra_De_Navegação">
       <a href="index.php">Home |</a>
        <b>Ofertas|</b>
        <a href="sac.php">SAC</a> |
        <a href="equipe.php">Equipe</a> |
        <a id="alternaTema" href="#">Alternar para Tema Escuro</a> 
    </nav>

<main class="ofertas">
    <h2 class="Titulo_principal">Catálogo de Veículos</h2>

    <p>Explore nosso estoque de clássicos com estilo, performance e história.</p>

    <a href="veiculo_form.php">
        <button type="button">Cadastrar Novo Veículo</button>
    </a>

    <table border="1" id="tabela-catalogo" style="margin-top: 20px;">
        <thead>
            <tr>
                <th>Imagem</th>
                <th>Veículo</th>
                <th>Modelo</th>
                <th>Ano</th>
                <th>Valor</th>
                <th>Código</th>
                <th>Ações</th>
            </tr>
        </thead>
        <script src="./js/tema.js"> defer</script>

        <tbody id="corpo-tabela-veiculos">

<?php if ($error): ?>
    <tr style="color: red;">
        <td colspan="7"><?= htmlspecialchars($error) ?></td>
    </tr>
<?php else: ?>
    <?php foreach ($veiculos as $v): ?>
        <tr>
            <td><img src="<?= $v['imagem'] ?>" width="120"></td>
            <td><?= $v['nome'] ?></td>
            <td><?= $v['modelo'] ?></td>
            <td><?= $v['ano'] ?></td>
            <td><?= $v['valor'] ?></td>
            <td><?= $v['id'] ?></td>
            <td>
                <a href="veiculo_editar.php?id=<?= $v['id'] ?>">Editar</a> |
                <a href="veiculo_excluir.php?id=<?= $v['id'] ?>">Excluir</a>
            </td>
        </tr>
    <?php endforeach; ?>
<?php endif; ?>
