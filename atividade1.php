<?php

class Funcionario {
    public int $id;
    public string $nome;
    public string $cargo;

    public function __construct(int $id, string $nome, string $cargo) {
        $this->id = $id;
        $this->nome = $nome;
        $this->cargo = $cargo;
    }

    public function calculaSalario(): float {

        return 3000.00;
    }
}

class Gerente extends Funcionario {
    public int $quantidadeDeColaboradores;

    public function __construct(int $id, string $nome, int $quantidadeDeColaboradores) {

        parent::__construct($id, $nome, "Gerente");
        $this->quantidadeDeColaboradores = $quantidadeDeColaboradores;
    }

    public function calculaSalario(): float {

        $salarioBase = parent::calculaSalario();
        $bonus = 500.00 * $this->quantidadeDeColaboradores;
        return $salarioBase + $bonus;
    }
}



$funcionario = new Funcionario(1, "Ana ", "Analista de Marketing");
echo "O salário de {$funcionario->nome} (ID: {$funcionario->id}, Cargo: {$funcionario->cargo}) é R$ " . number_format($funcionario->calculaSalario(), 2, ',', '.') . "\n";

$gerente = new Gerente(2, "João ", 5);
echo "O salário de {$gerente->nome} (ID: {$gerente->id}, Cargo: {$gerente->cargo}) é R$ " . number_format($gerente->calculaSalario(), 2, ',', '.') . "\n";

?>