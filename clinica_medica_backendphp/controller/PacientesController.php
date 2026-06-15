<?php
namespace App\Controller;

use App\Util\Functions as Util;
use App\Model\Pacientes;
use App\Dal\PacientesDao;
use App\View\PacientesView; 
use Exception;

class PacientesController {
    public static ?string $msg = null;

    public static function cadastrar(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
            $nome = Util::prepararTexto($_POST["nome"]);
            $cpf = Util::prepararTexto($_POST["cpf"]);
            $telefone = Util::prepararTexto($_POST["telefone"]);
            $data_nascimento = Util::prepararTexto($_POST["data_nascimento"]);

            try {
                $paciente = Pacientes::criar(null, $nome, $cpf, $telefone, $data_nascimento);
                
                if (PacientesDao::cpfExiste($paciente->getCpf())) { 
                    throw new Exception("Este CPF já está cadastrado no sistema.");
                }

                $id = PacientesDao::cadastrar($paciente);
                header("Location: ?p=pac_list");
                exit;

            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }
        PacientesView::formulario(self::$msg);
    }

    public static function editar(): void {
        $paciente = null;
        
        if (isset($_GET["alt"])) {
            $paciente = PacientesDao::buscarPorId((int) $_GET["alt"]);
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
            [$id, $nome, $cpf, $telefone, $data_nascimento] = array_map([Util::class, "prepararTexto"], array_values($_POST));

            try {
                $pacienteAtualizado = Pacientes::criar((int)$id, $nome, $cpf, $telefone, $data_nascimento);
                if (PacientesDao::cpfExisteEmOutroId($pacienteAtualizado->getCpf(), $pacienteAtualizado->getId())) {
                    throw new Exception("Este CPF já está sendo utilizado por outro paciente.");
                }
                PacientesDao::editar($pacienteAtualizado);
                header("Location: ?p=pac_list");
                exit;
            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }
        PacientesView::formulario(self::$msg, $paciente);
    }

    public static function listar(?int $deletar = null): void {
        $pacientes = PacientesDao::listar();
        PacientesView::listar($pacientes, $deletar);
    }

    public static function deletar(): void {
        if (isset($_GET["del"])) {
            self::listar((int)$_GET["del"]);
        }

        if (isset($_GET["deletar"])) {
            PacientesDao::excluir((int)$_GET["deletar"]);
            header("Location: ?p=pac_list");
            exit;
        }
    }
}