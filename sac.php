<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" type="text/CSS" href= "css/style.css">
    <title>LTAJ ClassicCars</title>
</head>
<body>
    <header class="cabeçalho">
         <img src="./imagens/LOGO SEM FUNDO BRANCO.png" alt="Logo da empresa" class="Logo" width="150"> 
        <h1>Classic Cars: O carro dos seus sonhos com o estilo do passado e o conforto do presente.</h1>
    </header>
      <nav id="Barra_De_Navegação">
       <a href="index.php">Home |</a>
       <a href="ofertas.php">Ofertas |</a>
       <b>SAC |</b>
       <a href="equipe.php">Equipe |</a>
        <a id="alternaTema" href="#">Alternar para Tema Escuro</a> 
    </nav>
    <main class="sac">
        <h2 class="Titulo_principal">Serviço de atentimento ao cliente</h2>
        <p>Entre em contato enviando uma mensagem para a equipe do site.</p>
       <form action="#" method="post">
           <label for="id_nome">Nome do cliente:</label><br>
           <input type="text" name="nome" id="id_nome"><br><br>
           <label for="id_email">Email:</label><br>
           <input type="text" email="email" id="id_email"><br><br>
           <label for="id_cpf">CPF:</label><br>
           <input type="text" CPF="cpf" id="id_cpf"><br><br>
           <label for="assunto"> Assunto do contato: </label><br>
           <input type="id_assunto" assunto="assunto" id="id_assunto"><br><br>
           <label for="id_mensagem">Mensagem:</label><br>
           <textarea name="Mensagem" id="id_mensagem"></textarea><br><br>
           <button type="submit">Enviar</button> 
       </form>

       
    </main>
    <?php include 'footer.php'; ?>
    <script src="js/validacao.js"> defer</script>
    <script src="./js/tema.js"> defer</script>
</body>

</html>


