<ul>
    <li><a href="?p=home">Home</a></li>
    <li><a href="?p=sobre">Sobre a Clínica</a></li>
    <li><a href="?p=medicos">Nossos Médicos</a></li>

    <?php if (isset($_SESSION['usuario_id'])): ?>
        
        <li><a href="?p=pac_list">Pacientes</a></li>
        <li><a href="?p=med_list">Gerenciar Médicos</a></li>
        <li><a href="?p=con_list">Consultas</a></li>
        
        <li><a href="?p=logout" style="color: red;">Sair (<?= htmlspecialchars($_SESSION['usuario_nome']) ?>)</a></li>
    
    <?php else: ?>
        
        <li><a href="?p=login">Acesso Funcionário</a></li>
    
    <?php endif; ?>
</ul>