<?php
namespace App\View;
use App\Model\Consultas;

class ConsultasView {
    public static function formulario(?string $msg, ?Consultas $consulta = null, array $pacientes = [], array $medicos = []): void {
        ?>
        <h2><?= $consulta ? "Editar" : "Agendar" ?> Consulta</h2>
        
        <?php if ($msg !== null): ?>
            <div style="color:red"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form method="post" action="?p=<?= $consulta ? 'con_alt' : 'con_cad' ?>">
            <?php if ($consulta !== null): ?>
                <input type="hidden" name="id" value="<?= $consulta->getId() ?>">
                <input type="hidden" name="status" value="<?= htmlspecialchars($consulta->getStatus()) ?>">
            <?php endif; ?>
            
            <label>Paciente:</label>
            <select name="paciente_id" required>
                <?php foreach ($pacientes as $p): ?>
                    <option value="<?= $p->getId() ?>" <?= ($consulta && $consulta->getPacienteId() === $p->getId()) ? 'selected' : '' ?>>
                        <?= htmlspecialchars($p->getNome()) ?> (CPF: <?= htmlspecialchars($p->getCpf()) ?>)
                    </option>
                <?php endforeach; ?>
            </select><br>

            <label>Médico:</label>
            <select name="medico_id" required>
                <?php foreach ($medicos as $m): ?>
                    <option value="<?= $m->getId() ?>" <?= ($consulta && $consulta->getMedicoId() === $m->getId()) ? 'selected' : '' ?>>
                        Dr(a). <?= htmlspecialchars($m->getNome()) ?> (<?= htmlspecialchars($m->getEspecialidade()) ?>)
                    </option>
                <?php endforeach; ?>
            </select><br>

            <label>Data:</label>
            <input type="date" name="data_consulta" value="<?= $consulta ? htmlspecialchars($consulta->getDataConsulta()) : '' ?>" required><br>

            <label>Horário:</label>
            <select name="horario" required>
                <option value="">Selecione o horário</option>
                <?php
                $inicio = strtotime('08:00');
                $fim = strtotime('18:00');
                
                for ($i = $inicio; $i <= $fim; $i += 1800) {
                    $hora_value = date('H:i:s', $i); 
                    $hora_texto = date('H:i', $i);  
                    $selected = ($consulta && $consulta->getHorario() === $hora_value) ? 'selected' : '';
                    echo "<option value=\"{$hora_value}\" {$selected}>{$hora_texto}</option>";
                }
                ?>
            </select><br>

            <button type="submit">Salvar</button>
        </form>
        <?php
    }

    public static function listar(array $consultas, ?int $deletar = null): void {
        ?>
        <h2>Agenda de Consultas</h2>
        <a href="?p=con_cad">Nova Consulta</a><br><br>
        
        <?php if ($deletar !== null): ?>
            <div style="color:red">
                Deseja excluir do banco? 
                <a href="?p=con_del&deletar=<?= $deletar ?>">SIM</a> | 
                <a href="?p=con_list">NÃO</a>
            </div><br>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Paciente ID</th>
                <th>Médico ID</th>
                <th>Data</th>
                <th>Horário</th>
                <th>Status</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($consultas as $c): ?>
                <tr>
                    <td><?= $c->getId() ?></td>
                    <td><?= $c->getPacienteId() ?></td>
                    <td><?= $c->getMedicoId() ?></td>
                    <td><?= htmlspecialchars($c->getDataConsulta()) ?></td>
                    <td><?= htmlspecialchars($c->getHorario()) ?></td>
                    <td><b><?= htmlspecialchars($c->getStatus()) ?></b></td>
                    <td>
                        <a href="?p=con_alt&alt=<?= $c->getId() ?>">Editar</a> | 
                        <a href="?p=con_cancelar&id=<?= $c->getId() ?>">Cancelar</a> |
                        <a href="?p=con_del&del=<?= $c->getId() ?>">Excluir BD</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }
}