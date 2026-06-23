<?php


class Funcionario {
    public $nome;
    public $salario;
    public $cargo;

    public function __construct($nome, $salario, $cargo = "Funcionário") {
        $this->nome = $nome;
        $this->salario = $salario;
        $this->cargo = $cargo;
    }

    public function calcularBonus() {
        return $this->salario * 0.10;
    }

    public function exibirDados() {
        echo "Nome: " . $this->nome . "<br>";
        echo "Cargo: " . $this->cargo . "<br>";
    
        echo "Bônus: " . $this->calcularBonus() . "<br><br>";
    }
}

class Gerente extends Funcionario {
    
    public function __construct($nome, $salario) {
        parent::__construct($nome, $salario, "Gerente");
    }

    public function calcularBonus() {
        return $this->salario * 0.20;
    }
}

class Desenvolvedor extends Funcionario {

    public function __construct($nome, $salario) {

        parent::__construct($nome, $salario, "Desenvolvedor");
    }

    public function calcularBonus() {
        return $this->salario * 0.15;
    }
}

$gerente = new Gerente("João", 10000);
$desenvolvedor = new Desenvolvedor("Maria", 10000);


$gerente->exibirDados();
$desenvolvedor->exibirDados();

?>