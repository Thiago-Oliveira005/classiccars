<?php
// veiculo_form.php

$action = $_GET['action'] ?? 'novo';
$id = $_GET['id'] ?? null;

?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ClassicCars - Cadastro de Veículo</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="cabeçalho">
    <img src="./imagens/LOGO SEM FUNDO BRANCO.png" alt="Logo" class="Logo" width="150">
    <h1>ClassicCars — Administre seu estoque de clássicos</h1>
</header>

  <nav id="Barra_De_Navegação">
       <a href="index.php">Home |</a>
        <b>Ofertas|</b>
        <a href="sac.php">SAC</a> |
        <a href="equipe.php">Equipe</a> |
        <a id="alternaTema" href="#">Alternar para Tema Escuro</a> 
    </nav>

<main>
    <h2><?= $action == 'editar' ? 'Editar Veículo' : 'Cadastrar Novo Veículo' ?></h2>

    <form id="form_veiculo">

        <label for="veiculo">Veículo</label>
        <input type="text" id="veiculo" 
               value="<?= htmlspecialchars($_GET['veiculo'] ?? '') ?>" required>

        <label for="modelo">Modelo</label>
        <input type="text" id="modelo" 
               value="<?= htmlspecialchars($_GET['modelo'] ?? '') ?>" required>

        <label for="ano">Ano</label>
        <input type="number" id="ano" 
               value="<?= htmlspecialchars($_GET['ano'] ?? '') ?>" required>

        <label for="valor">Valor</label>
        <input type="text" id="valor" 
               value="<?= htmlspecialchars($_GET['valor'] ?? '') ?>" required>

        <label for="imagem">Imagem (URL ou nome do arquivo)</label>
        <input type="text" id="imagem" 
               value="<?= htmlspecialchars($_GET['imagem'] ?? '') ?>" required>

        <button type="submit">
            <?= $action == 'editar' ? 'Salvar Alterações' : 'Cadastrar Veículo' ?>
        </button>
    </form>

</main>

<?php include 'footer.php'; ?>

<!-- MODAL -->
<div class="modal-overlay" id="modalOverlay">
    <div class="modal">
        <h3 id="modalMessage">Mensagem aqui</h3>
        <button id="btnModalOK">OK</button>
    </div>
</div>

<script>
    window.VEICULO_ACTION = "<?= $action ?>";
    window.VEICULO_ID = "<?= $id ?>";
</script>

<script src="js/tema.js"></script>
<script src="js/veiculo.js"></script>

</body>
</html>
