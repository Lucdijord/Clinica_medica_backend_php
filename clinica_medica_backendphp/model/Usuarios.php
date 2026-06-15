<?php

namespace App\Model;

use InvalidArgumentException;

class Usuarios{
    private ?int $id;
    private string $nome;
    private string $email;
    private string $senha;
    private string $cpf;
    private string $data_nascimento;

    private function __construct(?int $id, string $nome, string $email, string $senha, string $cpf, string $data_nascimento) {
        $this->id = $id;
        $this->nome = $nome;
        $this->email = $email;
        $this->senha = $senha;
        $this->cpf = $cpf;
        $this->data_nascimento = $data_nascimento;
    }

    public static function criar(?int $id, string $nome, string $email, string $senha, string $cpf, string $data_nascimento): self {
        if (trim($nome) === '') {
            throw new InvalidArgumentException("Nome inválido.");
        }
        if (trim($cpf) === '') {
            throw new InvalidArgumentException("CPF inválido.");
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException("Email inválido.");
        }
        if (strlen($senha) < 6 || strlen($senha) > 72) {
            throw new InvalidArgumentException("A senha deve possuir entre 6 e 72 caracteres.");
        }

        $cpf_limpo = preg_replace('/[^0-9]/', '', $cpf);
        if (strlen($cpf_limpo) !== 11) {
            throw new InvalidArgumentException("O CPF deve conter exatamente 11 dígitos numéricos.");
        }

        $data_minima = date('Y-m-d', strtotime('-120 years'));
        $data_atual = date('Y-m-d');
        if ($data_nascimento > $data_atual) {
            throw new \InvalidArgumentException("A data de nascimento não pode estar no futuro.");
        }
        if ($data_nascimento < $data_minima) {
            throw new \InvalidArgumentException("Data de nascimento inválida (muito antiga, você é o drácula?).");
        }
    
        return new self($id, $nome, $email, $senha, $cpf_limpo, $data_nascimento);
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getEmail(): string { return $this->email; }
    public function getSenha(): string { return $this->senha; }
    public function getCpf(): string { return $this->cpf; }
    public function getDataNascimento(): string { return $this->data_nascimento; }
}