<?php
namespace App\Dal;

use App\Dal\conexao_db\Conn;
use App\Model\Usuarios;

use PDO;
use Exception;
use PDOException;

abstract class UsuariosDao{

    public static function cadastrar(Usuarios $usuario) : int {
        try{
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("INSERT INTO usuarios (nome, email, senha, cpf, data_nascimento) VALUES (:nome, :email, :senha, :cpf, :data_nascimento)");
            
            $sql->bindValue(":nome", $usuario->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":email", $usuario->getEmail(), PDO::PARAM_STR);
            $sql->bindValue(":senha", password_hash($usuario->getSenha(), PASSWORD_DEFAULT), PDO::PARAM_STR);
            $sql->bindValue(":cpf", $usuario->getCpf(), PDO::PARAM_STR);
            $sql->bindValue(":data_nascimento", $usuario->getDataNascimento(), PDO::PARAM_STR);
            
            $sql->execute();
            return (int) $pdo->lastInsertId();

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }
    }

    public static function listar(): array {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM usuarios");
            $sql->execute();
            $res = $sql->fetchAll(PDO::FETCH_ASSOC);

            $usuarios = [];
            foreach($res as $dados){
                $usuarios[] = Usuarios::criar(
                    $dados["id"],
                    $dados["nome"],
                    $dados["email"],
                    $dados["senha"],
                    $dados["cpf"],
                    $dados["data_nascimento"]
                );
            }
            return $usuarios;

        }catch(PDOException $e){
            throw new PDOException($e->getMessage());
        }   
    }

    public static function excluir(int $id): void{
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("DELETE FROM usuarios WHERE id=?");
            $sql->execute([$id]);

            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao deletar Usuário");    
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function buscarPorId(int $id): ?Usuarios  {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM usuarios WHERE id=?");
            $sql->execute([$id]);

            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dados) return null;

            return Usuarios::criar(
                $dados["id"],
                $dados["nome"],
                $dados["email"],
                $dados["senha"],
                $dados["cpf"],
                $dados["data_nascimento"]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function editar(Usuarios $usuario) : void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE usuarios SET nome=:nome, email=:email, cpf=:cpf, data_nascimento=:data_nascimento WHERE id=:id");
            
            $sql->bindValue(":nome", $usuario->getNome(), PDO::PARAM_STR);
            $sql->bindValue(":email", $usuario->getEmail(), PDO::PARAM_STR);
            $sql->bindValue(":cpf", $usuario->getCpf(), PDO::PARAM_STR);
            $sql->bindValue(":data_nascimento", $usuario->getDataNascimento(), PDO::PARAM_STR);
            $sql->bindValue(":id", $usuario->getId(), PDO::PARAM_INT);

            $sql->execute();
            
            if ($sql->rowCount() !== 1) {
                throw new Exception("Erro ao processar a edição");
            }
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function login(string $email, string $senha): ?Usuarios {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM usuarios WHERE email = :email");
            $sql->bindValue(":email", $email, PDO::PARAM_STR);
            $sql->execute();
            
            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if ($dados && password_verify($senha, $dados['senha'])) {
                return Usuarios::criar(
                    $dados["id"],
                    $dados["nome"],
                    $dados["email"],
                    $dados["senha"],
                    $dados["cpf"],
                    $dados["data_nascimento"]
                );
            }
            return null;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function emailExiste(string $email): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM usuarios WHERE email = :email");
            $sql->bindValue(":email", $email, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function cpfExiste(string $cpf): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM usuarios WHERE cpf = :cpf");
            $sql->bindValue(":cpf", $cpf, PDO::PARAM_STR);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function validarRecuperacaoSenha(string $cpf, string $data_nascimento): ?Usuarios {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT * FROM usuarios WHERE cpf = :cpf AND data_nascimento = :data_nascimento");
            $sql->bindValue(":cpf", $cpf, PDO::PARAM_STR);
            $sql->bindValue(":data_nascimento", $data_nascimento, PDO::PARAM_STR);
            $sql->execute();
            
            $dados = $sql->fetch(PDO::FETCH_ASSOC);

            if (!$dados) return null;

            return Usuarios::criar(
                $dados["id"],
                $dados["nome"],
                $dados["email"],
                $dados["senha"],
                $dados["cpf"],
                $dados["data_nascimento"]
            );
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function atualizarSenha(int $id, string $senha): void {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("UPDATE usuarios SET senha = :senha WHERE id = :id");
            $sql->bindValue(":senha", password_hash($senha, PASSWORD_DEFAULT), PDO::PARAM_STR);
            $sql->bindValue(":id", $id, PDO::PARAM_INT);
            
            $sql->execute();
        } catch (PDOException $e) {
            throw $e;
        }
    }

    public static function cpfExisteEmOutroId(string $cpf, int $id): bool {
        try {
            $pdo = Conn::getConn();
            $sql = $pdo->prepare("SELECT id FROM usuarios WHERE cpf = :cpf AND id != :id");
            $sql->bindValue(":cpf", $cpf, PDO::PARAM_STR);
            $sql->bindValue(":id", $id, PDO::PARAM_INT);
            $sql->execute();
            return $sql->rowCount() > 0;
        } catch (PDOException $e) {
            throw $e;
        }
    }
}