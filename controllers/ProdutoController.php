<?php
require_once __DIR__ . '/../models/Produto.php';
class ProdutoController {
private $model;
public function __construct(){
$this->model = new Produto();
}
public function listarP(){
$produtos = $this->model->listarP();
include 'views/produto/listar.php';
}
public function criarP(){
include 'views/produto/criar.php';
}
public function salvarP($nome,$categoria,$preco,$quantidade){
$this->model->criarP($nome,$categoria,$preco,$quantidade);
header("Location: index.php");
}
public function editarP($id){
$produtos = $this->model->buscarP($id);
include 'views/produto/editar.php';
}
public function atualizarP($id,$nome,$categoria,$preco,$quantidade){
$this->model->atualizarP($id,$nome,$categoria,$preco,$quantidade);
header("Location: index.php");
}
public function excluirP($id){
$this->model->excluirP($id);
header("Location: index.php");
}
}