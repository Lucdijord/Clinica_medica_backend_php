<?php
namespace App\Dal;

use App\Dal\conexao_db\Conn;
use App\Model\Medicos;

use PDO;
use Exception;
use PDOException;

abstract class MedicosDao{

    public static function cadastrar(Medicos $medico) : int {
        try{
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("INSERT INTO medicos (nome, crm, especialidade, telefone) VALUES (:nome, :crm, :especialidade, :telefone)");
            
            $sql->bindValue(":nome", $medico->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":crm", $medico->getCrm(), PDO::PARAM_STR);
            $sql->bindValue(":especialidade", $medico->getEspecialidade(), PDO::PARAM_STR);
            $sql->bindValue(":telefone", $medico->getTelefone(), PDO::PARAM_STR);
            
            $sql->execute();
            return (int) $pdo->lastInsertId();

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }
    }

    public static function listar(): array {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM medicos");
            $sql->execute();
            $res = $sql->fetchAll(PDO::FETCH_ASSOC);

            $medicos = [];
            foreach($res as $dados){
                $medicos[] = Medicos::criar(
                    $dados["id"],
                    $dados["nome"],
                    $dados["crm"],
                    $dados["especialidade"],
                    $dados["telefone"]
                );
            }
            return $medicos;

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }   
    }

    public static function excluir(int $id): void{
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("DELETE FROM medicos WHERE id=?");
            $sql->execute([$id]);

            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao deletar Médico");    
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function buscarPorId(int $id): ?Medicos  {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM medicos WHERE id=?");
            $sql->execute([$id]);

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dados) return null;

            return Medicos::criar(
                $dados["id"],
                $dados["nome"],
                $dados["crm"],
                $dados["especialidade"],
                $dados["telefone"]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function editar(Medicos $medico) : void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE medicos SET nome=:nome, crm=:crm, especialidade=:especialidade, telefone=:telefone WHERE id=:id");
            
            $sql->bindValue(":nome", $medico->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":crm", $medico->getCrm(), PDO::PARAM_STR);
            $sql->bindValue(":especialidade", $medico->getEspecialidade(), PDO::PARAM_STR);
            $sql->bindValue(":telefone", $medico->getTelefone(), PDO::PARAM_STR);
            $sql->bindValue(":id", $medico->getId(), PDO::PARAM_INT);
            $sql->execute();
            
            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao processar a edição");
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function crmExiste(string $crm): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM medicos WHERE crm = :crm");
            $sql->bindValue(":crm", $crm, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function crmExisteEmOutroId(string $crm, int $id): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM medicos WHERE crm = :crm AND id != :id");
            $sql->bindValue(":crm", $crm, PDO::PARAM_STR);
            $sql->bindValue(":id", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}