<?php
class Produto{
    public string $nome;
    public float $preco;
    public int $estoque;

    public function exibir(){
        echo "Produto: {$this->nome} <br> Valor: {$this->preco} <br> Estoque: {$this->estoque} unidade(s)<br>";
    }
}
    $produtos = new Produto();
    $produtos->nome = "Bicicleta";
    $produtos->preco = 3200;
    $produtos->estoque= 10;
    $produtos->exibir();
    echo "<hr>";

    class Aluno{
        public string $nome;
        public float $nota1;
        public float $nota2;
        public function calcular(){
            return $media =($this->nota1 + $this->nota2) /2;
        }
        public function exibir(){
            echo "Aluno: {$this->nome} <br> Média: {$this->calcular()}";
        }
    }
    $alunos = new Aluno();
    $alunos->nome = "José Carlos";
    $alunos->nota1 = 10;
    $alunos->nota2 = 9 ;
    $alunos-> exibir();