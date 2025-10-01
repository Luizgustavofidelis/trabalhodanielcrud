<?php

require_once(__DIR__ . "/../dao/HabilidadeDAO.php");

class HabilidadeController {

    private HabilidadeDAO $habilidadeDAO;

    public function __construct() {
        $this->habilidadeDAO = new HabilidadeDAO();
    }

    public function buscarPorTipo(string $tipo) {
        return $this->habilidadeDAO->buscarPorTipo($tipo);
    }
}
