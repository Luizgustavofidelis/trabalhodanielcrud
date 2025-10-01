<?php

require_once(__DIR__ . "/Geracao.php");
require_once(__DIR__ . "/../controller/HabilidadeController.php");

class Pokemon {

    private $id;
    private $nome;
    private $descricao;
    private $link;
    private $tipo1;
    private $tipo2;
    private $evolucao;
    private ?Geracao $geracao;

    // Getter e Setter para id
    public function getId() {
        return $this->id;
    }

    public function setId($id): self {
        $this->id = $id;
        return $this;
    }

    // Getter e Setter para nome
    public function getNome() {
        return $this->nome;
    }

    public function setNome($nome): self {
        $this->nome = $nome;
        return $this;
    }

    // Getter e Setter para descricao
    public function getDescricao() {
        return $this->descricao;
    }

    public function setDescricao($descricao): self {
        $this->descricao = $descricao;
        return $this;
    }

    // Getter e Setter para link
    public function getLink() {
        return $this->link;
    }

    public function setLink($link): self {
        $this->link = $link;
        return $this;
    }

    // Getter e Setter para tipo1
    public function getTipo1() {
        return $this->tipo1;
    }

    public function setTipo1($tipo1): self {
        $this->tipo1 = $tipo1;
        return $this;
    }

    // Getter e Setter para tipo2
    public function getTipo2() {
        return $this->tipo2;
    }

    public function setTipo2($tipo2): self {
        $this->tipo2 = $tipo2;
        return $this;
    }

    // Getter e Setter para evolucao
    public function getEvolucao() {
        return $this->evolucao;
    }

    public function setEvolucao($evolucao): self {
        $this->evolucao = $evolucao;
        return $this;
    }

    // Getter e Setter para geracao
    public function getGeracao(): ?Geracao {
        return $this->geracao;
    }

    public function setGeracao(?Geracao $geracao): self {
        $this->geracao = $geracao;
        return $this;
    }

    // Métodos para verificar imagens dos tipos
    public function getVerificaTipo1() {
        return "imagens/tipos/" . strtolower($this->tipo1) . ".png";
    }

    public function getVerificaTipo2() {
        if ($this->tipo2 && $this->tipo2 != "Não Tem") {
            return "imagens/tipos/" . strtolower($this->tipo2) . ".png";
        }
        return null;
    }

    // Método para buscar habilidades do tipo
    public function getHabilidadesPorTipo(string $tipo) {
        $habilidadeCont = new HabilidadeController();
        return $habilidadeCont->buscarPorTipo($tipo);
    }

    // Método para gerar o card do Pokémon individual
public function getGeraCard() {
    echo "<div style='width: 300px; min-height: 350px; background-color: white; padding: 15px; border-radius: 12px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); margin: 10px; display: flex; flex-direction: column; justify-content: space-between;'>";
    
    // Conteúdo principal
    echo "<div>";
    echo "<h3 style='text-align: center; margin-bottom: 10px;'>Pokémon: " . htmlspecialchars($this->getNome()) . "</h3>";
    echo "<p><strong>Descrição:</strong> " . nl2br(htmlspecialchars($this->getDescricao())) . "</p>";
    echo "<p><strong>Fase evolutiva:</strong> " . htmlspecialchars($this->getEvolucao()) . "</p>";
    echo "<p><strong>Tipo 1:</strong> <span style='background-color: #ffcccb; color: #a00; padding: 4px 8px; border-radius: 12px; font-weight: bold;'>" . htmlspecialchars($this->getTipo1()) . "</span></p>";
    if ($this->getTipo2() && $this->getTipo2() != "Não Tem") {
        echo "<p><strong>Tipo 2:</strong> <span style='background-color: #add8e6; color: #004080; padding: 4px 8px; border-radius: 12px; font-weight: bold;'>" . htmlspecialchars($this->getTipo2()) . "</span></p>";
    }
    echo "<hr>";
    
    echo "<div style='text-align: center; margin-bottom: 10px;'>";
    echo "<img src='" . htmlspecialchars($this->getLink()) . "' alt='Imagem do Pokémon' style='max-width: 100%; max-height: 150px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.15);'>";
    echo "</div>";

    echo "<h4>Habilidades:</h4>";
    $habilidadeTipo1 = $this->getHabilidadesPorTipo($this->getTipo1());
    if ($habilidadeTipo1) {
        echo "<p><strong>Tipo 1 (" . htmlspecialchars($this->getTipo1()) . "):</strong><br>";
        echo "Vantagem: " . htmlspecialchars($habilidadeTipo1->getVantagem()) . "<br>";
        echo "Desvantagem: " . htmlspecialchars($habilidadeTipo1->getDesvantagem()) . "</p>";
    } else {
        echo "<p><strong>Tipo 1 (" . htmlspecialchars($this->getTipo1()) . "):</strong> Habilidades não encontradas.</p>";
    }

    if ($this->getTipo2() && $this->getTipo2() != "Não Tem") {
        $habilidadeTipo2 = $this->getHabilidadesPorTipo($this->getTipo2());
        if ($habilidadeTipo2) {
            echo "<p><strong>Tipo 2 (" . htmlspecialchars($this->getTipo2()) . "):</strong><br>";
            echo "Vantagem: " . htmlspecialchars($habilidadeTipo2->getVantagem()) . "<br>";
            echo "Desvantagem: " . htmlspecialchars($habilidadeTipo2->getDesvantagem()) . "</p>";
        }
    }

    echo "</div>"; 
    echo "</div>"; 
}
}