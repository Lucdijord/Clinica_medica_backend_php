<?php
namespace App\View;

class LoginView {
    
    public static function formulario(?string $msg, string $csrf_token): void {
        ?>
        <h2>Acesso Restrito - Clínica</h2>
        
        <?php if($msg !== null): ?>
            <div class="alert">
                <?= htmlspecialchars($msg) ?>
                <span class="close" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>

        <form action="?p=login" method="post">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
            
            <label>E-mail:</label>
            <input type="email" name="email" required>

            <label>Senha:</label>
            <input type="password" name="senha" required>

            <button type="submit">Entrar</button>
        </form>
        
        <br>
        <a href="?p=recuperar">Esqueci minha senha</a>
        <br> 
        <a href="?p=usu_cad">Cadastrar Novo Funcionário</a>
        <?php
    }

    public static function recuperarSenha(?string $msg): void {
        ?>
        <h2>Recuperação de Senha</h2>
        
        <?php if($msg !== null): ?>
            <div class="alert">
                <?= htmlspecialchars($msg) ?>
                <span class="close" onclick="this.parentElement.style.display='none'">&times;</span>
            </div>
        <?php endif; ?>

        <form action="?p=recuperar" method="post">
            <label>Digite seu CPF (Apenas números):</label>
            <input type="text" name="cpf" required>

            <label>Data de Nascimento:</label>
            <input type="date" name="data_nascimento" required>

            <button type="submit">Validar Dados</button>
        </form>
        
        <br>
        <a href="?p=login">Voltar ao Login</a>
        <?php
    }

    public static function novaSenha(?string $msg): void {
        ?>
        <h2>Criar Nova Senha</h2>
        
        <?php if($msg !== null): ?>
            <div class="alert" style="color: red; margin-bottom: 15px;">
                <?= htmlspecialchars($msg) ?>
            </div>
        <?php endif; ?>

        <form action="?p=nova_senha" method="post">
            <label>Digite a Nova Senha:</label>
            <input type="password" name="senha" required><br><br>

            <label>Confirme a Nova Senha:</label>
            <input type="password" name="senha_confirma" required><br><br>

            <button type="submit">Salvar Nova Senha</button>
        </form>
        <?php
    }
}