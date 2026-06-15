<?php
namespace App\Dal;

use App\Dal\conexao_db\Conn;
use App\Model\Pacientes;

use PDO;
use Exception;
use PDOException;

abstract class PacientesDao{

    public static function cadastrar(Pacientes $paciente) : int {
        try{
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("INSERT INTO pacientes (nome, cpf, telefone, data_nascimento) VALUES (:nome, :cpf, :telefone, :data_nascimento)");
            
            $sql->bindValue(":nome", $paciente->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":cpf", $paciente->getCpf(), PDO::PARAM_STR);
            $sql->bindValue(":telefone", $paciente->getTelefone(), PDO::PARAM_STR);
            $sql->bindValue(":data_nascimento", $paciente->getDataNascimento(), PDO::PARAM_STR);
            
            $sql->execute();
            return (int) $pdo->lastInsertId();

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }
    }

    public static function listar(): array {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM pacientes");
            $sql->execute();
            $res = $sql->fetchAll(PDO::FETCH_ASSOC);

            $pacientes = [];
            foreach($res as $dados){
                $pacientes[] = Pacientes::criar(
                    $dados["id"],
                    $dados["nome"],
                    $dados["cpf"],
                    $dados["telefone"],
                    $dados["data_nascimento"]
                );
            }
            return $pacientes;

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }   
    }

    public static function excluir(int $id): void{
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("DELETE FROM pacientes WHERE id=?");
            $sql->execute([$id]);

            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao deletar Paciente");    
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function buscarPorId(int $id): ?Pacientes  {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM pacientes WHERE id=?");
            $sql->execute([$id]);

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dados) return null;

            return Pacientes::criar(
                $dados["id"],
                $dados["nome"],
                $dados["cpf"],
                $dados["telefone"],
                $dados["data_nascimento"]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function editar(Pacientes $paciente) : void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE pacientes SET nome=:nome, cpf=:cpf, telefone=:telefone, data_nascimento=:data_nascimento WHERE id=:id");
            
            $sql->bindValue(":nome", $paciente->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":cpf", $paciente->getCpf(), PDO::PARAM_STR);
            $sql->bindValue(":telefone", $paciente->getTelefone(), PDO::PARAM_STR);
            $sql->bindValue(":data_nascimento", $paciente->getDataNascimento(), PDO::PARAM_STR);
            $sql->bindValue(":id", $paciente->getId(), PDO::PARAM_INT);

            $sql->execute();
            
            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao processar a edição");
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function cpfExiste(string $cpf): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM pacientes WHERE cpf = :cpf");
            $sql->bindValue(":cpf", $cpf, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function cpfExisteEmOutroId(string $cpf, int $id): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM pacientes WHERE cpf = :cpf AND id != :id");
            $sql->bindValue(":cpf", $cpf, PDO::PARAM_STR);
            $sql->bindValue(":id", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}