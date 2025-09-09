<?php
/**
 * Componente de Perfil para o LinkTree
 */
class Profile {
    private $name;
    private $description;
    private $avatarUrl;
    
    /**
     * Construtor do componente de perfil
     * 
     * @param string $name Nome do usuário
     * @param string $description Descrição ou biografia
     * @param string $avatarUrl URL da imagem de perfil
     */
    public function __construct($name, $description, $avatarUrl) {
        $this->name = $name;
        $this->description = $description;
        $this->avatarUrl = $avatarUrl;
    }
    
    /**
     * Renderiza o perfil
     * 
     * @return string HTML do perfil
     */
    public function render() {
        return sprintf(
            '<div class="profile-container">
                <div class="profile-avatar">
                    <img src="%s" alt="%s">
                </div>
                <div class="profile-info">
                    <h1>%s</h1>
                    <p>%s</p>
                </div>
            </div>',
            htmlspecialchars($this->avatarUrl),
            htmlspecialchars($this->name),
            htmlspecialchars($this->name),
            htmlspecialchars($this->description)
        );
    }
}