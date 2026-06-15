<?php
declare(strict_types=1);
namespace App;

require_once "./Autoload.php";

use App\Controller\LoginController;
use App\Controller\UsuariosController;
use App\Controller\PacientesController;
use App\Controller\MedicosController;
use App\Controller\ConsultasController;

session_start();
?>
<!DOCTYPE HTML>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema Clínica Médica</title>
    <link rel="stylesheet" href="./asset/style.css">
</head>
<body>
    <header>
        <nav>
            <?php require_once("./menu.php");?>
        </nav>
    </header>
    <main>
    <?php
        $page = $_GET["p"] ?? "home";

        $paginas_publicas = [
            "home", 
            "sobre", 
            "medicos", 
            "login", 
            "logout", 
            "recuperar", 
            "nova_senha",
            "usu_cad"
        ];
        
        $pagina_livre = false;
        foreach ($paginas_publicas as $publica) {
            if ($page === $publica) {
                $pagina_livre = true;
                break;
            }
        }
        
        if (!$pagina_livre && !isset($_SESSION['usuario_id'])) {
            header("Location: ?p=login");
            exit;
        }
        
        match($page) {
            "home" => require_once("./view/home.php"),
            "sobre" => require_once("./view/sobre.php"),
            "medicos" => MedicosController::listarPublico(),
            
            "login" => LoginController::logar(),
            "logout" => LoginController::logout(),
            "recuperar" => LoginController::recuperarSenha(),
            "nova_senha" => LoginController::novaSenha(),
            
            "usu_cad" => UsuariosController::cadastrar(),
            
            "pac_list" => PacientesController::listar(),
            "pac_cad" => PacientesController::cadastrar(),
            "pac_alt" => PacientesController::editar(),
            "pac_del" => PacientesController::deletar(),
            
            "med_list" => MedicosController::listar(),
            "med_cad" => MedicosController::cadastrar(),
            "med_alt" => MedicosController::editar(),
            "med_del" => MedicosController::deletar(),
            
            "con_list" => ConsultasController::listar(),
            "con_cad" => ConsultasController::cadastrar(),
            "con_alt" => ConsultasController::editar(),
            "con_del" => ConsultasController::deletar(),
            "con_cancelar" => ConsultasController::cancelar(),
            
            default => require_once("./view/404.php"),
        };
    ?>
    </main>
    <footer>
        <p>Copyright &copy; Clínica Médica - <?= date("Y") ?></p>
    </footer>

</body>
</html>