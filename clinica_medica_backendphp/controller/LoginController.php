<?php
namespace App\Controller;

use App\Util\Functions as Util;
use App\Dal\UsuariosDao;
use App\View\LoginView;
use Exception;
use InvalidArgumentException;

class LoginController {
    public static ?string $msg = null;

    public static function logar(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["email"])) {
            
            if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
                self::$msg = "Erro de segurança: Token CSRF inválido.";
            } else {
                $email = Util::prepararTexto($_POST["email"]); 
                $senha = trim($_POST["senha"]); 

                try {
                    $usuario = UsuariosDao::login($email, $senha);

                    if ($usuario) {

                        session_regenerate_id(true);

                        $_SESSION['usuario_id'] = $usuario->getId();
                        $_SESSION['usuario_nome'] = $usuario->getNome();
                        
                        setcookie('ultimo_login', date('Y-m-d H:i:s'), time() + (86400 * 7), "/");

                        header("Location: ?p=home");
                        exit;
                    } else {
                        throw new Exception("E-mail ou senha incorretos.");
                    }
                } catch(Exception $e) {
                    self::$msg = $e->getMessage();
                }
            }
        }
        
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        LoginView::formulario(self::$msg, $_SESSION['csrf_token']);
    }

    public static function logout(): void {
        session_unset();
        session_destroy();
        header("Location: ?p=login");
        exit;
    }

    public static function recuperarSenha(): void {
        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["cpf"])) {
            $cpf = Util::prepararTexto($_POST["cpf"]);
            $data_nascimento = Util::prepararTexto($_POST["data_nascimento"]);

            try {
                $usuario = UsuariosDao::validarRecuperacaoSenha($cpf, $data_nascimento);

                if ($usuario) {
                    $_SESSION['id_recuperacao'] = $usuario->getId();
                    header("Location: ?p=nova_senha");
                    exit;
                } else {
                    throw new Exception("Dados não conferem. Verifique o CPF e a Data de Nascimento.");
                }

            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }
        
        LoginView::recuperarSenha(self::$msg);
    }

    public static function novaSenha(): void {
        if (!isset($_SESSION['id_recuperacao'])) {
            header("Location: ?p=login");
            exit;
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["senha"])) {
            $senha = trim($_POST["senha"]);
            $senha_confirma = trim($_POST["senha_confirma"]);

            try {
                if (strlen($senha) < 6 || strlen($senha) > 72) {
                    throw new InvalidArgumentException("A nova senha deve possuir entre 6 e 72 caracteres.");
                }
                if ($senha !== $senha_confirma) {
                    throw new Exception("As senhas não coincidem. Tente novamente.");
                }

                $usuario = UsuariosDao::buscarPorId($_SESSION['id_recuperacao']);
                if ($usuario && password_verify($senha, $usuario->getSenha())) {
                    throw new Exception("A nova senha não pode ser igual à sua senha atual.");
                }

                UsuariosDao::atualizarSenha($_SESSION['id_recuperacao'], $senha);

                unset($_SESSION['id_recuperacao']);

                header("Location: ?p=login");
                exit;

            } catch(Exception $e) {
                self::$msg = $e->getMessage();
            }
        }

        LoginView::novaSenha(self::$msg);
    }
}