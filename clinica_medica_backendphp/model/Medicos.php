<?php

namespace App\Model;

use InvalidArgumentException;

class Medicos{
    private ?int $id;
    private string $nome;
    private string $crm;
    private string $especialidade;
    private string $telefone;

    private function __construct(?int $id, string $nome, string $crm, string $especialidade, string $telefone){
        $this->id = $id;
        $this->nome = $nome;
        $this->crm = $crm;
        $this->especialidade = $especialidade;
        $this->telefone = $telefone;
    }

    public static function criar(?int $id, string $nome, string $crm, string $especialidade, string $telefone): self {
        if (trim($nome) === '') {
            throw new InvalidArgumentException("Nome inválido.");
        }
        if (strlen(trim($crm)) < 4) { 
            throw new InvalidArgumentException("CRM inválido ou muito curto.");
        }

        return new self($id, $nome, $crm, $especialidade, $telefone);
    }

    public function getId(): ?int { return $this->id; }
    public function getNome(): string { return $this->nome; }
    public function getCrm(): string { return $this->crm; }
    public function getEspecialidade(): string { return $this->especialidade; }
    public function getTelefone(): string { return $this->telefone; }
}