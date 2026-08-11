<?php

    $nome_marmita = "Feijão Tropeiro com Carne Moída";
    $imagem_marmita = "../img/food-image.webp";
    $ingredientes = [
        "Arroz branco soltinho",
        "Feijão tropeiro temperado",
        "Carne moída com legumes frescos",
        "Salada crocante de alface e tomate",
        "Sobremesa: Banana da estação"];
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doação - Pastoral Deus Vivo</title>
    <link rel="stylesheet" href="../css/doacao.css">
</head>
<body>
    
    <?php include '../include/menu_Index.php'; ?>

    <section class="food-week">
        <div class="box-food">
            <h1 class="food-title">Marmita da Semana</h1>
            <div class="info-food">
                <div class="img-food">
                    <img src="<?php echo $imagem_marmita; ?>" alt="<?php echo $nome_marmita; ?>">
                </div>
                    
                <div class="text-food">
                    <h2><?php echo $nome_marmita; ?></h2>
                    <p>Nesta semana, nossa equipe preparou um cardápio nutritivo e balanceado com os seguintes itens:</p>
                    
                    <div class="ingredients-container">
                        <h3>Ingredientes Principais:</h3>
                        <ul class="ingredients-list">
                            <?php foreach ($ingredientes as $ingrediente): ?>
                                <li>
                                    <span class="ingredient-bullet">•</span> 
                                    <?php echo $ingrediente; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="pix">
        <div class="pix-icon">
            
        </div>

        <h1 class="pix-title">Nossa chave PIX</h1>
        <p class="pix-subtitle">Se preferir contribuir financeiramente, use a chave abaixo. Qualquer valor se transforma em marmita, cobertor e acolhimento.</p>

        <div class="pix-card">
            <span class="pix-label">CHAVE PIX (E-MAIL)</span>

            <div class="pix-field">
                <span class="pix-value" id="pixValue">pastoral@gmail.com</span>
                <button class="pix-copy" onclick="copyPix()">Copiar</button>
            </div>

            <p class="pix-beneficiario">Beneficiário: Pastoral de Rua Deus Vivo · Guaratinguetá-SP</p>
        </div>
    </section>

    <section class="volunteer">
        <div class="volunteer-header">
            <h1>Seja um Voluntário</h1>
            <p>Doe seu tempo e talento! Veja as frentes em que você pode atuar e fazer a diferença na nossa comunidade.</p>
        </div>

        <div class="volunteer-cards">
            <div class="volunteer-card">
                <div class="volunteer-img">
                    <img src="../img/equipeCozinha.jpg" alt="Equipe de Cozinha">
                </div>
                <h3>Equipe de Cozinha</h3>
                <p>Ajude no preparo, higienização de alimentos e montagem de refeições nutritivas e saborosas com muito carinho.</p>
            </div>

            <div class="volunteer-card">
                <div class="volunteer-img">
                    <img src="../img/equipeRua.jpg" alt="Entrega de Marmitas">
                </div>
                <h3>Entrega de Marmitas</h3>
                <p>Participe das entregas diretas nas ruas de Guaratinguetá e Aparecida, levando comida, água e acolhimento.</p>
            </div>

            <div class="volunteer-card">
                <div class="volunteer-img">
                    <img src="../img/equipeGestao.jpg" alt="Gestão e Organização">
                </div>
                <h3>Gestão e Organização</h3>
                <p>Auxilie na logística de doações, redes sociais, administração e planejamento das nossas ações semanais.</p>
            </div>
        </div>

        <div class="volunteer-contact">
            <h2>Quer fazer parte? Entre em contato!</h2>
            <p>Fale diretamente com nossa equipe via WhatsApp ou Ligação:</p>
            <div class="phone-box">
                <span class="phone-number">(12) 12345-6769</span>
            </div>
        </div>
    </section>

    <section class="location">
        <div class="location-title">
            <h1>Nossa Localização</h1>
            <p>Venha nos conhecer ou entregar sua doação presencialmente!</p>
        </div>

        <div class="location-box">
            <div class="location-image">
                <iframe src="https://maps.google.com/maps?q=Pra%C3%A7a%20Nossa%20Sra.%20da%20Gl%C3%B3ria,%20200,%20Guaratinguet%C3%A1&t=&z=15&ie=UTF8&iwloc=&output=embed" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>

            <div class="location-text">
                <span class="location-badge">PONTO DE ENCONTRO</span>
                <h2>Paróquia Nossa Sra. da Glória</h2>
                <p class="address-detail">Praça Nossa Sra. da Glória, 200</p>
                <p class="address-detail">Bairro Pedregulho — Guaratinguetá / SP</p>
                <p class="address-detail">CEP: 12515-750</p>
                
                <a href="https://maps.google.com" target="_blank" class="location-button">Abrir no Google Maps</a>
            </div>
        </div>
    </section>

    <?php 
        $base_path = '../'; 
        include '../include/footer.php'; 
    ?>

    <script>
        function copyPix() {
            const pixKey = document.getElementById("pixValue").innerText;
            navigator.clipboard.writeText(pixKey);
            alert("Chave PIX copiada com sucesso!");
        }
    </script>

</body>
</html>