<?php
namespace App\Controllers;

class LoginController
{
    // Exibe a tela de login
    public function index()
    {
        require_once __DIR__ . '/../Views/login.php';
    }

    // Processa o formulário de login
    public function autenticar()
    {

        // Verifica se os campos foram preenchidos
        $email = trim($_POST['email'] ?? '');
        $senha = $_POST['senha'] ?? '';

        if (empty($email) || empty($senha)) {
            header('Location: /acoes/public/login?erro=campos');
            exit;
        }

        // Conecta ao banco
        require_once __DIR__ . '/../../config/mysql.php';

        // Procura o usuário pelo email
        $sql = "SELECT * FROM usuarios WHERE email = ?";

        $stmt = $con->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $res = $stmt->get_result();
        $row = $res->fetch_object();

        // Verifica se o usuário existe e se a senha está correta
        if ($row && password_verify($senha, $row->senha)) {

            session_regenerate_id(true);

            $_SESSION['idusuarios'] = $row->idusuarios;
            $_SESSION['email'] = $row->email;
            $_SESSION['nome'] = $row->nome;
            $_SESSION['tipo'] = $row->tipo;

            header('Location: /acoes/public/');
            exit;

        } else {

            header('Location: /acoes/public/login?erro=login');
            exit;
        }
    }

    public function logout(){
        $_SESSION = [];
        session_destroy();

        header('Location: /acoes/public/login');
        exit;
    }
}
