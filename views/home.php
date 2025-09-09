<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkTree</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="container">
        <!-- Renderizar o perfil -->
        <?php echo $profile->render(); ?>
        
        <!-- Renderizar os botões -->
        <div class="buttons-container">
            <?php foreach ($buttons as $button): ?>
                <?php echo $button->render(); ?>
            <?php endforeach; ?>
        </div>
        
        <footer>
            <p>&copy; <?php echo date('Y'); ?> LinkTree</p>
        </footer>
    </div>
    
    <script src="/js/script.js"></script>
</body>
</html>