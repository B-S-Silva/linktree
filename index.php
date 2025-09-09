<?php
// Arquivo principal da aplicação

// Definir constantes
define('BASE_PATH', __DIR__);

// Incluir componentes
require_once BASE_PATH . '/components/Button.php';
require_once BASE_PATH . '/components/Profile.php';

// Função para renderizar a página
function renderPage() {
    // Instanciar componentes
    $profile = new Profile('Usuário LinkTree', 'usuario@email.com', 'assets/profile.svg');
    
    // Criar botões
    $buttons = [
        new Button('Instagram', 'https://instagram.com/usuario', '#E1306C'),
        new Button('Twitter', 'https://twitter.com/usuario', '#1DA1F2'),
        new Button('YouTube', 'https://youtube.com/usuario', '#FF0000'),
        new Button('LinkedIn', 'https://linkedin.com/in/usuario', '#0077B5'),
        new Button('GitHub', 'https://github.com/usuario', '#333333')
    ];
    
    // Incluir o template da página
    include BASE_PATH . '/views/home.php';
}

// Renderizar a página
renderPage();