<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início</title>
    <link rel="stylesheet" href="./css/index.css">
</head>
<body>
    

    <?php include 'include/menu_Index.php'; ?>

    <section class="header-imagem">
        <div class="header-info-box">
            <h1 class="header-title">Ajude-nos a ajudar<br>o mundo</h1>
            <p class="header-text">Há 10 anos levando marmita, água e acolhimento para pessoas em situação de rua em Guaratinguetá e Aparecida-SP.</p>
            <div class="header-buttons">
                <a href="./pages/doacao.php" class="header-button-doacao">Fazer Doação</a>
                <a href="#sobre" class="header-button-historia">Conheça nossa história</a>
            </div>
        </div>
    </section>

    <section class="about" id="sobre">
        <div class="about-header">
            <span class="about-line"></span>
            <h2>Pastoral Deus Vivo</h2>
        </div>

        <div class="about-content">
            <div class="about-image">
                <img src="img/equipe-pastoral.jpeg" alt="Equipe Pastoral Deus Vivo">
            </div>

            <div class="about-text">
                <p>Somos uma pastoral filiada à paróquia Nossa Senhora da Glória, localizada em Guaratinguetá-SP, que entrega marmitas para pessoas em situação de vulnerabilidade. Nossa assistência ocorre todas as sextas-feiras a partir das 19h na região.</p>
                <p>O que começou com um pequeno grupo de amigos hoje mobiliza dezenas de voluntários, famílias parceiras e comerciantes que se uniram por um mesmo propósito: acolher com dignidade quem mais precisa.</p>
                <a href="./pages/doacao.php" class="about-button">Fazer Doação</a>
            </div>
        </div>
    </section>

    <section class="stats">
        <div class="stats-header">
            <h2>São 10 anos de trabalho e dedicação</h2>
            <p>Números que traduzem uma década de dedicação da comunidade a quem mais precisa.</p>
        </div>

        <div class="stats-cards">
            <div class="stats-card">
                <div class="stats-icon">
                    <img src="img/icon-food.png" alt="">
                </div>
                <h3>150+</h3>
                <p>Marmitas entregues toda semana</p>
            </div>

            <div class="stats-card">
                <div class="stats-icon">
                    <img src="img/icon-clock.png" alt="">
                </div>
                <h3>Sex 19h</h3>
                <p>Todas as sextas-feiras a partir das 19h</p>
            </div>

            <div class="stats-card">
                <div class="stats-icon">
                    <img src="img/icon-morador.png" alt="">
                </div>
                <h3>+300</h3>
                <p>Pessoas em situação de vulnerabilidade atendidas todos os meses</p>
            </div>
        </div>
    </section>

    <section class="video" id="video">

        <div class="video-box">
            <span class="video-line"></span>
            <h2>Participação na TV Aparecida</h2>
        </div>

        <div class="video-text">Nossa equipe foi convidada ao programa Família dos Devotos para contar a missão da Pastoral Deus Vivo.</div>

        <div class="video-wrapper">
            <iframe src="https://www.youtube.com/embed/xameZhKFusM?si=sPq8HEUy7iujKH9d" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
        </div>
    </section>


    <section class="gallery">
        <div class="gallery-header">
            <span class="gallery-line"></span>
            <h2>Galeria</h2>
        </div>

        <div class="gallery-grid">
            <div class="gallery-item">
                <img src="img/galeria1.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria2.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria3.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria4.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria5.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria6.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria7.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria8.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
            <div class="gallery-item">
                <img src="img/galeria9.jpg" alt="Galeria Pastoral Deus Vivo">
            </div>
        </div>
    </section>

    <?php 
        $base_path = './';
        include 'include/footer.php'; 
    ?>
    
</body>
</html>