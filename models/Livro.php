<?php 
require_once __DIR__ . "/../app/config/conexao.php";
class Livro {
    public function listar_l(){
        global $pdo;
        return $pdo->query("SELECT * FROM livros")
        ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function criar_l($titulo,$genero){
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO livros (titulo,genero) VALUES (?,?)");
        return $stmt->execute([$titulo,$genero]);
    }
    public function buscar_l($id){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM livros WHERE id=?");
        $stmt-> execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
   public function atualizar_l($id,$titulo,$genero){
        global $pdo;
        $stmt = $pdo->prepare("UPDATE livros SET titulo=?, genero=? WHERE id=?");
        return $stmt-> execute([$titulo,$genero,$id]);

    }
    public function excluir_l($id){
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM livros WHERE id=?");
        return $stmt->execute([$id]);
    }
}