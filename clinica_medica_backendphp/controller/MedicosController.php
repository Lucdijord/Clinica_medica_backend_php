<?php
namespace App\Controller;

use App\Util\Functions as Util;
use App\Model\Medicos;
use App\Dal\MedicosDao;
use App\View\MedicosView;
use Exception;

class MedicosController{
    public static ?string $msg = null;

    public static function cadastrar(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
            $nome = Util::prepararTexto($_POST["nome"]);
            $crm  = Util::prepararTexto($_POST["crm"]);
            $especialidade = Util::prepararTexto($_POST["especialidade"]);
            $telefone = Util::prepararTexto($_POST["telefone"]);

            try{
                $medico = Medicos::criar(null, $nome, $crm, $especialidade, $telefone);
                
                if (MedicosDao::crmExiste($crm)) {
                    throw new Exception("Este CRM já está cadastrado no sistema.");
                }

                $id = MedicosDao::cadastrar($medico);
                header("Location: ?p=med_list");
                exit;

            }catch(Exception $e){
                self::$msg = $e->getMessage();
            }
        }
        MedicosView::formulario(self::$msg);
    }

    public static function editar() : void {
        $medico = null;
        if (isset($_GET["alt"])) {
            $medico = MedicosDao::buscarPorId((int) $_GET["alt"]);
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
            [$id, $nome, $crm, $especialidade, $telefone] = array_map([Util::class, "prepararTexto"], array_values($_POST));
            try {
                $medicoAtualizado = Medicos::criar((int)$id, $nome, $crm, $especialidade, $telefone);
                if (MedicosDao::crmExisteEmOutroId($medicoAtualizado->getCrm(), $medicoAtualizado->getId())) {
                    throw new Exception("Este CRM já está cadastrado para outro médico.");
                }
                MedicosDao::editar($medicoAtualizado);
                header("Location: ?p=med_list");
                exit;
            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }
        MedicosView::formulario(self::$msg, $medico);
    }

    public static function listar(?int $deletar = null) : void {
        $medicos = MedicosDao::listar();
        MedicosView::listar($medicos, $deletar);
    }

    public static function listarPublico() : void {
        $medicos = MedicosDao::listar();
        
        MedicosView::listarPublico($medicos);
    }

    public static function deletar() : void {
        if (isset($_GET["del"])) {
            self::listar((int)$_GET["del"]);
        }

        if (isset($_GET["deletar"])) {
            MedicosDao::excluir((int)$_GET["deletar"]);
            header("Location: ?p=med_list");
            exit;
        }
    }
}