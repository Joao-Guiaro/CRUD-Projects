<h2>Livros</h2>

<a href="index.php?acao_l=criar_l">Cadastrar Novo Livro</a>

<ul>
<?php foreach($livros as $l) : ?>
    <li>
        <?= $l['titulo'] ?> - <?= $l['genero'] ?>
        <a href="index.php?acao_l=editar_l&id=<?= $l['id'] ?>">Editar</a>
        <a href="index.php?acao_l=excluir_l&id=<?= $l['id'] ?>">Excluir</a>
    </li>
<?php endforeach; ?>
</ul>