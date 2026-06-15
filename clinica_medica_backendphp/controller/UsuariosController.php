<?php
namespace App\Controller;

use App\Util\Functions as Util;
use App\Model\Usuarios;
use App\Dal\UsuariosDao;
use App\View\UsuariosView;
use Exception;

class UsuariosController{
    public static ?string $msg = null;

    public static function cadastrar(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["nome"])) {
            $nome = Util::prepararTexto($_POST["nome"]);
            $email = Util::prepararTexto($_POST["email"]);
            $senha = trim($_POST["senha"]); 
            $cpf = Util::prepararTexto($_POST["cpf"]);
            $data_nascimento = Util::prepararTexto($_POST["data_nascimento"]);

            try{
                $usuario = Usuarios::criar(null, $nome, $email, $senha, $cpf, $data_nascimento);
                
                if (UsuariosDao::emailExiste($email)) {
                    throw new Exception("E-mail já está em uso.");
                }
                if (UsuariosDao::cpfExiste($usuario->getCpf())) { 
                    throw new Exception("Este CPF já está cadastrado no sistema.");
                }

                $id = UsuariosDao::cadastrar($usuario);
                header("Location: ?p=login");
                exit;

            }catch(Exception $e){
                self::$msg = $e->getMessage();
            }
        }
        UsuariosView::formulario(self::$msg);
    }
}