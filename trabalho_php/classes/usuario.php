<?php

require_once 'Pessoa.php';

class Usuario extends Pessoa {
    private $matricula;

    public function __construct($nome, $cpf, $matricula) {
        parent::__construct($nome, $cpf);
        $this->matricula = $matricula;
    }

    public function getMatricula() {
        return $this->matricula;
    }
}

?>