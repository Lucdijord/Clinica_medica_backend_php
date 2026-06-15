<?php
namespace App\Dal;

use App\Dal\conexao_db\Conn;
use App\Model\Consultas;
use PDO;
use Exception;
use PDOException;

abstract class ConsultasDao{

    public static function cadastrar(Consultas $consulta) : int {
        try{
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("INSERT INTO consultas (paciente_id, medico_id, data_consulta, horario, status) VALUES (:paciente_id, :medico_id, :data_consulta, :horario, :status)");
            
            $sql->bindValue(":paciente_id", $consulta->getPacienteId(), PDO::PARAM_INT);
            $sql->bindValue(":medico_id", $consulta->getMedicoId(), PDO::PARAM_INT);
            $sql->bindValue(":data_consulta", $consulta->getDataConsulta(), PDO::PARAM_STR);
            $sql->bindValue(":horario", $consulta->getHorario(), PDO::PARAM_STR);
            $sql->bindValue(":status", $consulta->getStatus(), PDO::PARAM_STR);
            
            $sql->execute();
            return (int) $pdo->lastInsertId();

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }
    }

    public static function listar(): array {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM consultas ORDER BY data_consulta DESC, horario DESC");
            $sql->execute();
            $res = $sql->fetchAll(PDO::FETCH_ASSOC);

            $consultas = [];
            foreach($res as $dados){
                $consultas[] = Consultas::criar(
                    $dados["id"],
                    $dados["paciente_id"],
                    $dados["medico_id"],
                    $dados["data_consulta"],
                    $dados["horario"],
                    $dados["status"]
                );
            }
            return $consultas;

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }   
    }

    public static function buscarPorId(int $id): ?Consultas  {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM consultas WHERE id=?");
            $sql->execute([$id]);

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dados) return null;

            return Consultas::criar(
                $dados["id"],
                $dados["paciente_id"],
                $dados["medico_id"],
                $dados["data_consulta"],
                $dados["horario"],
                $dados["status"]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function editar(Consultas $consulta) : void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE consultas SET paciente_id=:paciente_id, medico_id=:medico_id, data_consulta=:data_consulta, horario=:horario, status=:status WHERE id=:id");
            
            $sql->bindValue(":paciente_id", $consulta->getPacienteId(), PDO::PARAM_INT);
            $sql->bindValue(":medico_id", $consulta->getMedicoId(), PDO::PARAM_INT);
            $sql->bindValue(":data_consulta", $consulta->getDataConsulta(), PDO::PARAM_STR);
            $sql->bindValue(":horario", $consulta->getHorario(), PDO::PARAM_STR);
            $sql->bindValue(":status", $consulta->getStatus(), PDO::PARAM_STR);
            $sql->bindValue(":id", $consulta->getId(), PDO::PARAM_INT);

            $sql->execute();
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function excluir(int $id): void{
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("DELETE FROM consultas WHERE id=?");
            $sql->execute([$id]);

            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao deletar Consulta");    
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function cancelar(int $id): void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE consultas SET status = 'Cancelada' WHERE id = ?");
            $sql->execute([$id]);

            if ($sql->rowCount() !== 1) {
                throw new Exception("A consulta já está cancelada ou ocorreu um erro.");
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function horarioOcupado(int $medico_id, string $data_consulta, string $horario): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM consultas WHERE medico_id = :medico_id AND data_consulta = :data_consulta AND horario = :horario AND status = 'Agendada'");
            $sql->bindValue(":medico_id", $medico_id, PDO::PARAM_INT);
            $sql->bindValue(":data_consulta", $data_consulta, PDO::PARAM_STR);
            $sql->bindValue(":horario", $horario, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function pacienteOcupado(int $paciente_id, string $data_consulta, string $horario): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM consultas WHERE paciente_id = :paciente_id AND data_consulta = :data_consulta AND horario = :horario AND status = 'Agendada'");
            $sql->bindValue(":paciente_id", $paciente_id, PDO::PARAM_INT);
            $sql->bindValue(":data_consulta", $data_consulta, PDO::PARAM_STR);
            $sql->bindValue(":horario", $horario, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}