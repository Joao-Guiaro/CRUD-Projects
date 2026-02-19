<h2>Editar Usuário</h2>

<form action="index.php?acao_l=atualizar_l" method="post">
    <input type="hidden" name="id" value="<?= $livros['id']?>">

    Titulo: <input name="titulo" value="<?= $livros['titulo'] ?>"><br><br>
    Genero: <input name="genero" value="<?= $livros['genero'] ?>"><br><br>
    <button>atualizar</button>
</form>