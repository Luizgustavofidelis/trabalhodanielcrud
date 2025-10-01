<?php

require_once(__DIR__ . "/../model/Pokemon.php");
require_once(__DIR__ . "/../dao/HabilidadeDAO.php"); // Adicionar esta linha

class PokemonService {

    public function validarPokemon(Pokemon $pokemon) {
        $erros = array();

        if(! $pokemon->getNome()) {
            array_push($erros, "Informe o nome do pokemon!");
        }

        if(! $pokemon->getDescricao()) {
            array_push($erros, "Informe a descrição do pokemon!");
        }

        if(! $pokemon->getLink()) {
            array_push($erros, "Informe o link da imagem!");
        }

        if(! $pokemon->getTipo1()) {
            array_push($erros, "Informe o tipo 1 do pokemon!");
        } else {
            // Validar se o tipo 1 existe na tabela de habilidades
            $habilidadeDAO = new HabilidadeDAO();
            if (!$habilidadeDAO->buscarPorTipo($pokemon->getTipo1())) {
                array_push($erros, "O Tipo 1 informado ('" . $pokemon->getTipo1() . "') não é um tipo válido de habilidade.");
            }
        }

        if(! $pokemon->getTipo2()) {
            array_push($erros, "Informe o tipo 2 do pokemon!");
        } else if ($pokemon->getTipo2() != "Não Tem") { // Apenas valida se não for "Não Tem"
            // Validar se o tipo 2 existe na tabela de habilidades
            $habilidadeDAO = new HabilidadeDAO();
            if (!$habilidadeDAO->buscarPorTipo($pokemon->getTipo2())) {
                array_push($erros, "O Tipo 2 informado ('" . $pokemon->getTipo2() . "') não é um tipo válido de habilidade.");
            }
        }

        if(! $pokemon->getEvolucao()) {
            array_push($erros, "Informe a fase evolutica do pokemon!");
        }

        if(! $pokemon->getGeracao()) {
            array_push($erros, "Informe a geração do pokemon!");
        }

        return $erros;
    }
}
