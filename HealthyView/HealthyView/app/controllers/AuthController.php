<?php
// app/controllers/AuthController.php

include_once "app/models/AuthModel.php";

class AuthController {
    private $model;
    private $connection;

    public function __construct($connection) {
        $this->connection = $connection;
        $this->model = new AuthModel($connection);
    }

    //  PÁGINA DE INICIO (LANDING) ---
    public function showLanding() {
        // Esta vista es pública y no requiere el layout de autenticación
        include_once "app/views/view_landing.php";
    }

    // --- ACCIONES DE AUTENTICACIÓN ---

    public function showLogin($error = null) {
        $errorMessage = $_GET['error'] ?? $error;
        $errorMap = [
            'acceso_denegado' => 'Error: Debes iniciar sesión para acceder a esa página.',
            'default' => 'Error: Acción no válida o sesión expirada.'
        ];
        $error = $errorMap[$errorMessage] ?? $errorMessage;
        include_once "app/views/view_login.php";
    }

    public function login() {
        if (isset($_POST["enviar"])) {
            $correo = $_POST["correo"];
            $pass = trim($_POST["pass"]);

            $usuario = $this->model->verificarUsuario($correo);

            if ($usuario && password_verify($pass, $usuario['passwordHash'])) {
                $_SESSION['usuario_id'] = $usuario['id'];
                $_SESSION['usuario_nombre'] = $usuario['nombre'] . ' ' . $usuario['apellidoPaterno'];
                $_SESSION['usuario_tipo'] = $usuario['tipoUsuario'];
                
                $idSesionBD = $this->model->registrarSesion($usuario['id'], $usuario['tipoUsuario']);
                $_SESSION['id_sesion_actual'] = $idSesionBD; 
                
                header("Location: index.php?action=dashboard");
                exit();
            } else {
                $this->showLogin("Correo o contraseña incorrectos.");
            }
        } else {
            $this->showLogin();
        }
    }

    public function showRegister($error = null) {
        include_once "app/views/view_registro.php";
    }

    public function register() {
        if (isset($_POST["enviar"])) {
            $nombre = trim($_POST["nombre"]);
            $apellidoPaterno = trim($_POST["apellidoPaterno"]);
            $apellidoMaterno = trim($_POST["apellidoMaterno"]);
            $correo = trim($_POST["correo"]);
            $pass = trim($_POST["pass"]);
            $pass_confirm = trim($_POST["pass_confirm"]);
            $fechaNacimiento = $_POST["fechaNacimiento"];
            $genero = $_POST["genero"];

            if ($pass !== $pass_confirm) {
                $this->showRegister("Las contraseñas no coinciden.");
                return;
            }
            
            if ($this->model->verificarCorreoExistente($correo)) {
                $this->showRegister("El correo electrónico ya está registrado.");
                return;
            }

            $pass_hash = password_hash($pass, PASSWORD_BCRYPT);
            $exito = $this->model->registrarPaciente($nombre, $apellidoPaterno, $apellidoMaterno, $correo, $pass_hash, $fechaNacimiento, $genero);

            if ($exito) {
                header("Location: index.php?action=showLogin&registro=exitoso");
                exit();
            } else {
                $this->showRegister("Error al registrar el usuario.");
            }
        } else {
            $this->showRegister();
        }
    }

    public function logout() {
        if (isset($_SESSION['id_sesion_actual'])) {
            $this->model->cerrarSesionBD($_SESSION['id_sesion_actual']);
        }

        session_unset();
        session_destroy();
        header("Location: index.php?action=showLanding"); 
        exit();
    }
}
?>