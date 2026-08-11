<?php
    define('BASE_URL', 'http://localhost/pastoral/');
?>

<header class="navbar">
    <div class="navbar-Logo">
        <img src="<?php echo BASE_URL; ?>/img/Logo Principal.png" alt="Pastoral de Rua Deus Vivo">
    </div>

    <nav class="navbar-Menu">
        <a href="<?php echo BASE_URL; ?>index.php" class="navbar-Link">INÍCIO</a>
        <a href="<?php echo BASE_URL; ?>pages/doacao.php" class="navbar-Link">DOAÇÃO</a>
        <a href="<?php echo BASE_URL; ?>pages/sobreNos.php" class="navbar-Link">SOBRE NÓS</a>
    </nav>

    <a href="<?php echo BASE_URL; ?>pages/login.php" class="navbar-Button">ÁREA RESTRITA</a>
</header>