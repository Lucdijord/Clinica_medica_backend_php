<?php
namespace App\View;

class UsuariosView {
    public static function formulario(?string $msg): void {
        ?>
        <h2>Cadastro de Novo Usuário (Admin)</h2>
        
        <?php if ($msg !== null): ?>
            <div style="color:red"><?= htmlspecialchars($msg) ?></div>
        <?php endif; ?>
        
        <form action="?p=usu_cad" method="post">
            <label>Nome Completo:</label>
            <input type="text" name="nome" required><br><br>

            <label>E-mail:</label>
            <input type="email" name="email" required><br><br>

            <label>Senha:</label>
            <input type="password" name="senha" required><br><br>

            <label>CPF (Apenas números):</label>
            <input type="text" name="cpf" required><br><br>

            <label>Data de Nascimento:</label>
            <input type="date" name="data_nascimento" required><br><br>

            <button type="submit">Cadastrar</button>
        </form>
        
        <br>
        <a href="?p=login">Voltar ao Login</a>
        <?php
    }
}