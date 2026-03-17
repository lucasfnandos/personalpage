<?php 
    include('config.php');
?>
<!DOCTYPE HTML>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Descrição do meu web site (SEO)">
    <meta name="keywords" content="palavras-chave,do,meu,site,varias,palavras,para,facilitar,a,busca">
    <link href="<?php echo INCLUDE_PATH; ?>style/style.css" rel="stylesheet">
    <link href="<?php echo INCLUDE_PATH; ?>style/fontawesome/css/all.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:ital,wght@0,300..800;1,300..800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="icon" type="image/x-icon" href="images/favicon.ico">
    <script type="text/javascript" src="<?php echo INCLUDE_PATH; ?>js/jquery.min.js"></script>
    <title>Lucas Soares</title>
</head>
<body>
    
    <base base="<?php echo INCLUDE_PATH; ?>"/>
    <?php 
        $url = isset($_GET['url']) ? $_GET['url'] : 'home';
        switch($url){
            case 'sobre':
                echo '<target target="sobre"/>';
                break;
            case 'portifolio':
                echo '<target target="portifolio"/>';
                break;
            case 'contato':
                echo '<target target="contato"/>';
                break;
        }
    ?>
    <header>
        <div class="center">
            <div class="logo left"><a href="<?php echo INCLUDE_PATH; ?>">|ls sites|</a></div>
            <nav class="desktop right">
                <ul>
                    <li><a href="<?php echo INCLUDE_PATH; ?>">Home</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>sobre">Sobre</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>portifolio">Portifólio</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>contato">Contato</a></li>
                </ul>
            </nav>
            <nav class="mobile right">
                <div class="botao-menu-mobile"><i class="fa-solid fa-bars"></i></div>
                <ul>
                    <li><a href="<?php echo INCLUDE_PATH; ?>">Home</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>sobre">Sobre</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>portifolio">Portifólio</a></li>
                    <li><a href="<?php echo INCLUDE_PATH; ?>contato">Contato</a></li>
                </ul>
            </nav>
            <div class="clear"></div>
        </div>
    </header>
    <div class="container-principal">
        <?php 
            if(file_exists('pages/'.$url.'.php')){
                include('pages/'.$url.'.php');
            } else {
                if($url != 'sobre' && $url != 'portifolio' && $url != 'contato'){
                    include('pages/404.php');
                    $page404 = true;
                } else {
                    include('pages/home.php');
                }
            }
        ?>
    </div>
    <footer <?php if(isset($page404) && $page404 == true) echo "class='stdfoot'"?>>
        <div class="center">
            <p>Todos os direitos reservados!</p>
        </div>
    </footer>
    <script type="text/javascript" src="<?php echo INCLUDE_PATH; ?>js/scripts.js"></script>
</body>
</html>