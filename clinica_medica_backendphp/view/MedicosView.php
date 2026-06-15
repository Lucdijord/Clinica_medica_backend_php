<?php
namespace App\View;
use App\Model\Medicos;

class MedicosView {
    public static function formulario(?string $msg, ?Medicos $medico = null): void {
        ?>
        <h2><?= $medico ? "Editar" : "Cadastrar" ?> Médico</h2>
        
        <?php if ($msg !== null): ?>
            <div style="color:red"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form method="post" action="?p=<?= $medico ? 'med_alt' : 'med_cad' ?>">
            <?php if ($medico !== null): ?>
                <input type="hidden" name="id" value="<?= $medico->getId() ?>">
            <?php endif; ?>
            
            <input type="text" name="nome" value="<?= $medico ? htmlspecialchars($medico->getNome()) : '' ?>" placeholder="Nome" required><br>
            <input type="text" name="crm" value="<?= $medico ? htmlspecialchars($medico->getCrm()) : '' ?>" placeholder="CRM" required><br>
            <input type="text" name="especialidade" value="<?= $medico ? htmlspecialchars($medico->getEspecialidade()) : '' ?>" placeholder="Especialidade" required><br>
            <input type="text" name="telefone" value="<?= $medico ? htmlspecialchars($medico->getTelefone()) : '' ?>" placeholder="Telefone" required><br>
            <button type="submit">Salvar</button>
        </form>
        <?php
    }

    public static function listar(array $medicos, ?int $deletar = null): void {
        ?>
        <h2>Lista de Médicos</h2>
        <a href="?p=med_cad">Novo Médico</a><br><br>
        
        <?php if ($deletar !== null): ?>
            <div style="color:red">
                Deseja deletar? 
                <a href="?p=med_del&deletar=<?= $deletar ?>">SIM</a> | 
                <a href="?p=med_list">NÃO</a>
            </div><br>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CRM</th>
                <th>Especialidade</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($medicos as $m): ?>
                <tr>
                    <td><?= $m->getId() ?></td>
                    <td><?= htmlspecialchars($m->getNome()) ?></td>
                    <td><?= htmlspecialchars($m->getCrm()) ?></td>
                    <td><?= htmlspecialchars($m->getEspecialidade()) ?></td>
                    <td>
                        <a href="?p=med_alt&alt=<?= $m->getId() ?>">Editar</a> | 
                        <a href="?p=med_del&del=<?= $m->getId() ?>">Deletar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }

    public static function listarPublico(array $medicos): void {
        ?>
        <h2>Nossos Médicos</h2>
        <ul>
            <?php foreach ($medicos as $m): ?>
                <li>
                    Dr(a). <?= htmlspecialchars($m->getNome()) ?> - 
                    Especialidade: <?= htmlspecialchars($m->getEspecialidade()) ?> 
                    (CRM: <?= htmlspecialchars($m->getCrm()) ?>)
                </li>
            <?php endforeach; ?>
        </ul>
        <?php
    }
}