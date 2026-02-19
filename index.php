<?php
require_once 'controllers/UsuarioController.php'; // linka o UsuarioController ao index
require_once 'controllers/ProdutoController.php'; // linka o ProdutoController ao index

$controllerU = new UsuarioController();
$acao = isset($_GET['acao']) ? $_GET['acao'] : 'listar';
if($acao == 'listar'){
$controllerU->listar();
}
if($acao == 'criar'){
$controllerU->criar();
}
if($acao == 'salvar'){
$controllerU->salvar($_POST['nome'], $_POST['email']);
}
if($acao == 'editar'){
$controllerU->editar($_GET['id']);
}
if($acao == 'atualizar'){
$controllerU->atualizar($_POST['id'], $_POST['nome'], $_POST['email']);
}
if($acao == 'excluir'){
$controllerU->excluir($_GET['id']);
}


$controllerP = new ProdutoController();
$acaoP = isset($_GET['acaoP']) ? $_GET['acaoP'] : 'listarP';
if($acaoP == 'listarP'){
$controllerP->listarP();
}
if($acaoP == 'criarP'){
$controllerP->criarP();
}
if($acaoP == 'salvarP'){
$controllerP->salvarP($_POST['nome'], $_POST['categoria'], $_POST['preco'], $_POST['quantidade']);
}
if($acaoP == 'editarP'){
$controllerP->editarP($_GET['id']);
}
if($acaoP == 'atualizarP'){
$controllerP->atualizarP($_POST['id'], $_POST['nome'], $_POST['categoria'], $_POST['preco'],$_POST['quantidade']);
}
if($acaoP == 'excluirP'){
$controllerP->excluirP($_GET['id']);
}