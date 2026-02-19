<?php 
require_once __DIR__ . "/../app/config/conexao.php";
class Usuario {
    public function listar(){
        global $pdo;
        return $pdo->query("SELECT * FROM alunos")
        ->fetchAll(PDO::FETCH_ASSOC);
    }
    public function criar($nome,$sala){
        global $pdo;
        $stmt = $pdo->prepare("INSERT INTO alunos (nome,sala) VALUES (?,?)");
        return $stmt->execute([$nome,$sala]);
    }
    public function buscar($id){
        global $pdo;
        $stmt = $pdo->prepare("SELECT * FROM alunos WHERE id=?");
        $stmt-> execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
   public function atualizar($id,$nome,$sala){
        global $pdo;
        $stmt = $pdo->prepare("UPDATE alunos SET nome=?, sala=? WHERE id=?");
        return $stmt-> execute([$nome,$sala,$id]);

    }
    public function excluir($id){
        global $pdo;
        $stmt = $pdo->prepare("DELETE FROM alunos WHERE id=?");
        return $stmt->execute([$id]);
    }
}