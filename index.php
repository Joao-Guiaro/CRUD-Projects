<?php
require_once 'controllers/UsuarioController.php';
require_once 'controllers/LivroController.php';
$controller = new UsuarioController();
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
if($acao == 'listar'){
    $controller->listar();
}
if($acao == 'criar'){
    $controller->criar();
}
if($acao == 'salvar'){
    $controller->salvar($_POST['nome'], $_POST['sala']);
}
if($acao == 'editar'){
    $controller->editar($_GET['id']);
}
if($acao == 'atualizar'){
    $controller->atualizar($_POST['id'], $_POST['nome'], $_POST['sala']);
}
if($acao == 'excluir'){
    $controller->excluir($_GET['id']);
}

$controller_l = new LivroController();
$acao_l = isset($_GET['acao_l']) ? $_GET['acao_l'] : 'listar_l';
if($acao_l == 'listar_l'){
    $controller_l->listar_l();
}
if($acao_l == 'criar_l'){
    $controller_l->criar_l();
}
if($acao_l == 'salvar_l'){
    $controller_l->salvar_l($_POST['titulo'], $_POST['genero']);
}
if($acao_l == 'editar_l'){
    $controller_l->editar_l($_GET['id']);
}
if($acao_l == 'atualizar_l'){
    $controller_l->atualizar_l($_POST['id'], $_POST['titulo'], $_POST['genero']);
}
if($acao_l == 'excluir_l'){
    $controller_l->excluir_l($_GET['id']);
}