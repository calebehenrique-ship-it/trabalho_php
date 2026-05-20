<?php

class Emprestimo {
    private $usuario;
    private $livro;
    private $data;

    public function __construct($usuario, $livro) {
        $this->usuario = $usuario;
        $this->livro = $livro;
        $this->data = date("d/m/Y");
    }

    public function emprestarLivro() {
        if ($this->livro->isDisponivel()) {
            $this->livro->setDisponivel(false);
        }
    }

    public function devolverLivro() {
        $this->livro->setDisponivel(true);
    }

    public function getData() {
        return $this->data;
    }
}

?>