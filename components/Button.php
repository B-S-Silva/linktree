<?php
/**
 * Componente de Botão para o LinkTree
 */
class Button {
    private $text;
    private $url;
    private $color;
    
    /**
     * Construtor do componente de botão
     * 
     * @param string $text Texto do botão
     * @param string $url URL para redirecionamento
     * @param string $color Cor do botão (formato hexadecimal)
     */
    public function __construct($text, $url, $color = '#000000') {
        $this->text = $text;
        $this->url = $url;
        $this->color = $color;
    }
    
    /**
     * Renderiza o botão
     * 
     * @return string HTML do botão
     */
    public function render() {
        return sprintf(
            '<a href="%s" class="linktree-button" style="background-color: %s;">%s</a>',
            htmlspecialchars($this->url),
            htmlspecialchars($this->color),
            htmlspecialchars($this->text)
        );
    }
}