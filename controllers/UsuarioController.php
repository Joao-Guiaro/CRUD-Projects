<?php
require_once __DIR__ . '/../models/Usuario.php';

class UsuarioController {
    private $model;
    public function __construct(){
        $this->model = new Usuario(); 
    }
    public function listar(){
        $usuarios = $this->model->listar();
        include 'views/listar.php';
    }
    public function criar(){
        include 'views/criar.php';
    }
    public function salvar($nome, $sala){
        $this->model->criar($nome, $sala);
        header("Location: index.php");
    }
    public function editar($id){
        $usuario = $this->model->buscar($id);
        include 'views/editar.php';
    }
    public function atualizar($id, $nome, $sala){
        $this->model->atualizar($id, $nome, $sala);
        header("Location: index.php");
    }
    public function excluir($id){
        $this->model->excluir($id);
        header("Location: index.php");
    }
}