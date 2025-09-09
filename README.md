# LinkTree Clone

Este é um clone simples do LinkTree, desenvolvido como parte de um exercício de aprendizado usando conceitos de componentes.

## Estrutura do Projeto

```
├── assets/           # Arquivos estáticos como imagens
├── components/       # Componentes PHP reutilizáveis
│   ├── Button.php    # Componente de botão
│   └── Profile.php   # Componente de perfil
├── css/              # Arquivos de estilo
│   └── style.css     # Estilos principais
├── js/               # Scripts JavaScript
│   └── script.js     # Script principal
├── views/            # Templates de visualização
│   └── home.php      # Página inicial
├── .htaccess         # Configurações do Apache
├── index.php         # Ponto de entrada da aplicação
└── README.md         # Este arquivo
```

## Como Executar

1. Certifique-se de ter o PHP instalado (versão 7.0 ou superior)
2. Clone este repositório
3. Inicie um servidor PHP local:

```bash
php -S localhost:8000
```

4. Acesse http://localhost:8000 no seu navegador

## Personalização

Para personalizar os links e informações do perfil, edite o arquivo `index.php`:

```php
// Altere as informações do perfil
$profile = new Profile('Seu Nome', 'sua@email.com', 'caminho/para/sua/foto.jpg');

// Altere os botões
$buttons = [
    new Button('Nome do Link', 'https://seu-link.com', '#cor-em-hex'),
    // Adicione mais botões conforme necessário
];
```

## Recursos Adicionais

- Estilização responsiva para dispositivos móveis
- Efeitos de hover nos botões
- Animações simples ao clicar