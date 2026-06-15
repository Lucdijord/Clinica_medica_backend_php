<?php
namespace App\Controller;

use App\Util\Functions as Util;
use App\Model\Consultas;
use App\Dal\ConsultasDao;
use App\Dal\MedicosDao;
use App\Dal\PacientesDao;
use App\View\ConsultasView;
use Exception;

class ConsultasController{
    public static ?string $msg = null;

    public static function cadastrar(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["paciente_id"])) {
            $paciente_id   = Util::prepararTexto($_POST["paciente_id"]);
            $medico_id     = Util::prepararTexto($_POST["medico_id"]);
            $data_consulta = Util::prepararTexto($_POST["data_consulta"]);
            $horario       = Util::prepararTexto($_POST["horario"]);

            try {
                $consulta = Consultas::criar(null, (int)$paciente_id, (int)$medico_id, $data_consulta, $horario);
                
                if (ConsultasDao::horarioOcupado((int)$medico_id, $data_consulta, $horario)) {
                    throw new Exception("Este médico já possui uma consulta agendada para este horário.");
                }

                if (ConsultasDao::pacienteOcupado((int)$paciente_id, $data_consulta, $horario)) {
                    throw new Exception("Este paciente já tem uma consulta marcada neste mesmo horário com outro médico.");
                }

                ConsultasDao::cadastrar($consulta);
                header("Location: ?p=con_list");
                exit;

            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }
        
        $pacientes = PacientesDao::listar();
        $medicos = MedicosDao::listar();
        ConsultasView::formulario(self::$msg, null, $pacientes, $medicos);
    }

    public static function editar() : void {
        $consulta = null;
        if (isset($_GET["alt"])) {
            $consulta = ConsultasDao::buscarPorId((int) $_GET["alt"]);
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["paciente_id"])) {
            $id            = Util::prepararTexto($_POST["id"]);
            $paciente_id   = Util::prepararTexto($_POST["paciente_id"]);
            $medico_id     = Util::prepararTexto($_POST["medico_id"]);
            $data_consulta = Util::prepararTexto($_POST["data_consulta"]);
            $horario       = Util::prepararTexto($_POST["horario"]);
            $status        = Util::prepararTexto($_POST["status"]);

            try {
                $consultaAtualizada = Consultas::criar((int)$id, (int)$paciente_id, (int)$medico_id, $data_consulta, $horario, $status);
                $consultaOriginal = ConsultasDao::buscarPorId((int)$id);
                $mudouDataOuHorario = ($consultaOriginal->getDataConsulta() !== $data_consulta || $consultaOriginal->getHorario() !== $horario);

                if ($mudouDataOuHorario) {
                    if (ConsultasDao::horarioOcupado((int)$medico_id, $data_consulta, $horario)) {
                        throw new Exception("Este médico já possui uma consulta agendada para este horário.");
                    }
                    if (ConsultasDao::pacienteOcupado((int)$paciente_id, $data_consulta, $horario)) {
                        throw new Exception("Este paciente já tem uma consulta marcada neste mesmo horário.");
                    }
                }

                ConsultasDao::editar($consultaAtualizada);
                header("Location: ?p=con_list");
                exit;

            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }

        $pacientes = PacientesDao::listar();
        $medicos = MedicosDao::listar();
        ConsultasView::formulario(self::$msg, $consulta, $pacientes, $medicos);
    }

    public static function listar(?int $deletar = null) : void {
        $consultas = ConsultasDao::listar();
        ConsultasView::listar($consultas, $deletar);
    }

    public static function deletar() : void {
        if (isset($_GET["del"])) {
            self::listar((int)$_GET["del"]);
        }

        if (isset($_GET["deletar"])) {
            ConsultasDao::excluir((int)$_GET["deletar"]);
            header("Location: ?p=con_list");
            exit;
        }
    }

    public static function cancelar() : void {
        if (isset($_GET["id"])) {
            try {
                ConsultasDao::cancelar((int)$_GET["id"]);
                header("Location: ?p=con_list");
                exit;
            } catch (Exception $e) {
                self::$msg = $e->getMessage();
                self::listar();
            }
        }
    }
}