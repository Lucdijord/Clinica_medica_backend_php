<?php
namespace App\View;
use App\Model\Pacientes;

class PacientesView {
    public static function formulario(?string $msg, ?Pacientes $paciente = null): void {
        ?>
        <h2><?= $paciente ? "Editar" : "Cadastrar" ?> Paciente</h2>
        
        <?php if ($msg !== null): ?>
            <div style="color:red"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form method="post" action="?p=<?= $paciente ? 'pac_alt' : 'pac_cad' ?>">
            <?php if ($paciente !== null): ?>
                <input type="hidden" name="id" value="<?= $paciente->getId() ?>">
            <?php endif; ?>
            
            <input type="text" name="nome" value="<?= $paciente ? htmlspecialchars($paciente->getNome()) : '' ?>" placeholder="Nome" required><br>
            <input type="text" name="cpf" value="<?= $paciente ? htmlspecialchars($paciente->getCpf()) : '' ?>" placeholder="CPF" required><br>
            <input type="text" name="telefone" value="<?= $paciente ? htmlspecialchars($paciente->getTelefone()) : '' ?>" placeholder="Telefone" required><br>
            <input type="date" name="data_nascimento" value="<?= $paciente ? htmlspecialchars($paciente->getDataNascimento()) : '' ?>" required><br>
            <button type="submit">Salvar</button>
        </form>
        <?php
    }

    public static function listar(array $pacientes, ?int $deletar = null): void {
        ?>
        <h2>Lista de Pacientes</h2>
        <a href="?p=pac_cad">Novo Paciente</a><br><br>
        
        <?php if ($deletar !== null): ?>
            <div style="color:red">
                Tem certeza que deseja deletar? 
                <a href="?p=pac_del&deletar=<?= $deletar ?>">SIM</a> | 
                <a href="?p=pac_list">NÃO</a>
            </div><br>
        <?php endif; ?>

        <table border="1">
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>CPF</th>
                <th>Ações</th>
            </tr>
            <?php foreach ($pacientes as $p): ?>
                <tr>
                    <td><?= $p->getId() ?></td>
                    <td><?= htmlspecialchars($p->getNome()) ?></td>
                    <td><?= htmlspecialchars($p->getCpf()) ?></td>
                    <td>
                        <a href="?p=pac_alt&alt=<?= $p->getId() ?>">Editar</a> | 
                        <a href="?p=pac_del&del=<?= $p->getId() ?>">Deletar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <?php
    }
}