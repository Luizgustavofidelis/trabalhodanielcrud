<?php

class Habilidade {

    private $id;
    private $tipo;
    private $vantagem;
    private $desvantagem;

    public function getId() {
        return $this->id;
    }

    public function setId($id): self {
        $this->id = $id;
        return $this;
    }

    public function getTipo() {
        return $this->tipo;
    }

    public function setTipo($tipo): self {
        $this->tipo = $tipo;
        return $this;
    }

    public function getVantagem() {
        return $this->vantagem;
    }

    public function setVantagem($vantagem): self {
        $this->vantagem = $vantagem;
        return $this;
    }

    public function getDesvantagem() {
        return $this->desvantagem;
    }

    public function setDesvantagem($desvantagem): self {
        $this->desvantagem = $desvantagem;
        return $this;
    }
}
