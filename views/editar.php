<h2>Editar Usuário</h2>

<form action="index.php?acao=atualizar" method="post">
    <input type="hidden" name="id" value="<?= $usuario['id']?>">

    Nome: <input name="nome" value="<?= $usuario['nome'] ?>"><br><br>
    Sala: <input name="sala" value="<?= $usuario['sala'] ?>"><br><br>
    <button>atualizar</button>
</form>