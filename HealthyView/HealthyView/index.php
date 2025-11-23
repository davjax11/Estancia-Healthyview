<?php
// index.php

session_start();
date_default_timezone_set('America/Mexico_City');

include_once "config/db_connection.php";

// 1. CAMBIO: La acción por defecto ahora es 'showLanding'
$action = $_GET['action'] ?? 'showLanding';

// 2. CAMBIO: Añadimos 'showLanding' a las acciones públicas
$publicActions = [
    'showLanding',
    'showLogin',
    'login',
    'showRegister',
    'register',
    'logout'
];

$apiActions = [
    'getHorariosDisponibles'
];

// --- RUTEO ---

if (in_array($action, $publicActions)) {
    include_once "app/controllers/AuthController.php";
    $controller = new AuthController($connection);
    
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        // Si la acción no existe, mandar al landing
        $controller->showLanding();
    }
} 
else if (in_array($action, $apiActions)) {
    // ... (Resto del código igual para API) ...
    if (!isset($_SESSION['usuario_id'])) {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'No autorizado']);
        exit();
    }
    
    if ($_SESSION['usuario_tipo'] == 'Paciente') {
        include_once "app/controllers/PacienteController.php";
        $controller = new PacienteController($connection);
        if (method_exists($controller, $action)) {
            $controller->$action();
        }
    } else {
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Acción no permitida para este rol']);
        exit();
    }
}
else if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'Paciente') {
    include_once "app/controllers/PacienteController.php";
    $controller = new PacienteController($connection);
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        $controller->dashboard();
    }
} 
else if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'Administrador') {
    include_once "app/controllers/AdminController.php";
    $controller = new AdminController($connection);
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        $controller->dashboard();
    }
}
else if (isset($_SESSION['usuario_id']) && $_SESSION['usuario_tipo'] == 'Medico') {
    include_once "app/controllers/MedicoController.php";
    $controller = new MedicoController($connection);
    if (method_exists($controller, $action)) {
        $controller->$action();
    } else {
        $controller->dashboard();
    }
}
else {
    // Usuario no logueado intentando acceder a zona privada -> Mandar a Login
    header("Location: index.php?action=showLogin&error=acceso_denegado");
    exit();
}
?>