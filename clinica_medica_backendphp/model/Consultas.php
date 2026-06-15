<?php
namespace App\Model;

use InvalidArgumentException;

class Consultas{
    private ?int $id;
    private int $paciente_id;
    private int $medico_id;
    private string $data_consulta;
    private string $horario;
    private string $status;

    private function __construct(?int $id, int $paciente_id, int $medico_id, string $data_consulta, string $horario, string $status){
        $this->id = $id;
        $this->paciente_id = $paciente_id;
        $this->medico_id = $medico_id;
        $this->data_consulta = $data_consulta;
        $this->horario = $horario;
        $this->status = $status;
    }

    public static function criar(?int $id, int $paciente_id, int $medico_id, string $data_consulta, string $horario, string $status = "Agendada"): self {
        if ($data_consulta < date('Y-m-d')) {
            throw new InvalidArgumentException("Não é permitido agendar consultas no passado.");
        }
        if ($data_consulta === date('Y-m-d')) {
            date_default_timezone_set('America/Sao_Paulo'); 
            if ($horario <= date('H:i:s')) {
                throw new InvalidArgumentException("Não é possível agendar uma consulta em um horário que já passou.");
            }
        }
        if (strlen($horario) === 5) {
            $horario .= ':00';
        }

        $horariosPermitidos = [
            '08:00:00','08:30:00','09:00:00','09:30:00','10:00:00','10:30:00',
            '11:00:00','11:30:00','12:00:00','12:30:00','13:00:00','13:30:00',
            '14:00:00','14:30:00','15:00:00','15:30:00','16:00:00','16:30:00',
            '17:00:00','17:30:00','18:00:00'];

        $horarioValido = false;
        foreach ($horariosPermitidos as $horarios) {
            if ($horario === $horarios) {
                $horarioValido = true;
                break; 
            }
        }
        if (!$horarioValido) {
            throw new InvalidArgumentException("Não atendemos nesse horário!");
        }

        return new self($id, $paciente_id, $medico_id, $data_consulta, $horario, $status);
    }

    public function getId(): ?int { return $this->id; }
    public function getPacienteId(): int { return $this->paciente_id; }
    public function getMedicoId(): int { return $this->medico_id; }
    public function getDataConsulta(): string { return $this->data_consulta; }
    public function getHorario(): string { return $this->horario; }
    public function getStatus(): string { return $this->status; }
}