<h2>Produtos</h2>
<a href="index.php?acaoP=criarP">Novo Produto</a>
<br><br>
<table border="1" cellpadding="8" cellspacing="0">
<tr>
<th>ID</th>
<th>Nome</th>
<th>Categoria</th>
<th>Preço</th>
<th>Quantidade</th>
<th>Ações</th>
</tr>
<?php foreach($produtos as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><?= $p['nome'] ?></td>
<td><?= $p['categoria'] ?></td>
<td><?= $p['preco'] ?></td>
<td><?= $p['quantidade'] ?></td>

<td>
<a href="index.php?acaoP=editarP&id=<?= $p['id'] ?>">Editar</a> |
<a href="index.php?acaoP=excluirP&id=<?= $p['id'] ?>">Excluir</a>
</td>
</tr>
<?php endforeach; ?>
</table>
