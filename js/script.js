/**
 * Script para o LinkTree
 */

document.addEventListener('DOMContentLoaded', function() {
    // Adicionar efeito de clique nos botões
    const buttons = document.querySelectorAll('.linktree-button');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            // Adicionar efeito visual ao clicar
            this.style.transform = 'scale(0.95)';
            
            // Restaurar após um curto período
            setTimeout(() => {
                this.style.transform = '';
            }, 150);
        });
    });
});