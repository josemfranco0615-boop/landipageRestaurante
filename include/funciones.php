<?php

// require 'app.php'

function incluirTemplates($nombre): void {
    // echo TEMPLATES_URL."$nombre.php";
    include __DIR__ . "/templates/$nombre.php";
}

function auth() {
    session_start();

    if (!isset($_SESSION['login'])) {
        header("Location: /admin/login.php");
        exit;
    }
}




define('BASE_URL', '/landipageRestaurante/');