<?php

namespace App\Model;

use InvalidArgumentException;

class Pacientes{
    private ?int $id;
    private string $nome;
    private string $cpf;
    private string $telefone;
    private string $data_nascimento;

    private function __construct(?int $id, string $nome, string $cpf, string $telefone, string $data_nascimento){
        $this->id = $id;
        $this->nome = $nome;
        $this->cpf = $cpf;
        $this->telefone = $telefone;
        $this->data_nascimento = $data_nascimento;
    }

    public static function criar(?int $id, string $nome, string $cpf, string $telefone, string $data_nascimento): self{
        if (trim($nome) === '') {
            throw new InvalidArgumentException("Nome inválido.");
        }
        if (trim($cpf) === '') {
            throw new InvalidArgumentException("CPF inválido.");
        }

        $cpfLimpo = preg_replace('/[^0-9]/', '', $cpf);
        if (strlen($cpfLimpo) !== 11) {
            throw new \InvalidArgumentException("O CPF deve conter exatamente 11 dígitos numéricos.");
        }

        $data_minima = date('Y-m-d', strtotime('-120 years'));
        $data_atual = date('Y-m-d');
        if ($data_nascimento > $data_atual) {
            throw new \InvalidArgumentException("A data de nascimento não pode estar no futuro.");
        }
        if ($data_nascimento < $data_minima) {
            throw new \InvalidArgumentException("Data de nascimento inválida (muito antiga, você é o drácula?).");
        }
    
        return new self($id, $nome, $cpfLimpo, $telefone, $data_nascimento);
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getCpf(): string { return $this->cpf; }
    public function getTelefone(): string { return $this->telefone; }
    public function getDataNascimento(): string { return $this->data_nascimento; }


}