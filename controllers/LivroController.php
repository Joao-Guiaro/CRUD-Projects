<?php
require_once __DIR__ . '/../models/Livro.php';

class LivroController {
    private $model;
    public function __construct(){
        $this->model = new Livro(); 
    }
    public function listar_l(){
        $livros = $this->model->listar_l();
        include 'views/livros/listar.php';
    }
    public function criar_l(){
        include 'views/livros/criar.php';
    }
    public function salvar_l($titulo, $genero){
        $this->model->criar_l($titulo, $genero);
        header("Location: index.php");
    }
    public function editar_l($id){
        $livros = $this->model->buscar_l($id);
        include 'views/livros/editar.php';
    }
    public function atualizar_l($id, $titulo, $genero){
        $this->model->atualizar_l($id, $titulo, $genero);
        header("Location: index.php");
    }
    public function excluir_l($id){
        $this->model->excluir_l($id);
        header("Location: index.php");
    }
}