<?php

require_once 'classes/Pessoa.php';
require_once 'classes/Usuario.php';
require_once 'classes/Livro.php';
require_once 'classes/Emprestimo.php';

// Criando um usuário
$usuario = new Usuario(
    "João Silva",
    "123.456.789-00",
    "2026001"
);

// Criando um livro
$livro = new Livro(
    "Dom Casmurro",
    "Machado de Assis"
);

// Criando o empréstimo
$emprestimo = new Emprestimo(
    $usuario,
    $livro
);

// Realizando o empréstimo
$emprestimo->emprestarLivro();

// Exibindo os dados
echo "<pre>";
echo "📚 SISTEMA DE GESTÃO DE BIBLIOTECA\n\n";

echo "👤 Usuário:\n";
echo "Nome: " . $usuario->getNome() . "\n";
echo "CPF: " . $usuario->getCpf() . "\n";
echo "Matrícula: " . $usuario->getMatricula() . "\n\n";

echo "📖 Livro:\n";
echo "Título: " . $livro->getTitulo() . "\n";
echo "Autor: " . $livro->getAutor() . "\n\n";

echo "🔄 Empréstimo:\n";
echo "Data: " . $emprestimo->getData() . "\n";
echo "Status do livro: " .
    ($livro->isDisponivel() ? "Disponível" : "Emprestado") . "\n\n";

// Devolvendo o livro
$emprestimo->devolverLivro();

echo "✅ Livro devolvido com sucesso!\n";
echo "Status atual: " .
    ($livro->isDisponivel() ? "Disponível" : "Emprestado");

echo "</pre>";
?>