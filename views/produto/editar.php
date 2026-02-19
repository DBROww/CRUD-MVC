<h2>Editar Produto</h2>

<form method="post" action="index.php?acaoP=atualizarP">
    <input type="hidden" name="id" value=" <?= $produtos['id'] ?>">

    Nome: <input name="nome" value="<?= $produtos['nome'] ?>"><br><br>
    Categoria: <input name="categoria" value="<?= $produtos['categoria'] ?>"><br><br>
    Preço: <input name="preco" value="<?= $produtos['preco'] ?>"><br><br>
    Quantidade: <input name="quantidade" value="<?= $produtos['quantidade'] ?>"><br><br>

    <button>Atualizar</button>
</form>
