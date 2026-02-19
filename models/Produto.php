<?php
require_once __DIR__ . '/../app/config/conexao.php';
class Produto {
public function listarP(){
global $pdo;
return $pdo->query("SELECT * FROM produtos")
->fetchAll(PDO::FETCH_ASSOC);
}
public function criarP($nome,$categoria,$preco,$quantidade){
global $pdo;
$stmt = $pdo->prepare("INSERT INTO produtos (nome,categoria,preco,quantidade) VALUES (?,?,?,?)");
return $stmt->execute([$nome,$categoria,$preco,$quantidade]);
}
public function buscarP($id){
global $pdo;
$stmt = $pdo->prepare("SELECT * FROM produtos WHERE id=?");
$stmt->execute([$id]);
return $stmt->fetch(PDO::FETCH_ASSOC);
}
public function atualizarP($id,$nome,$categoria,$preco,$quantidade){
global $pdo;
$stmt = $pdo->prepare("UPDATE produtos SET nome=?,categoria=?,preco=?,quantidade=? WHERE id=?");
return $stmt->execute([$nome,$categoria,$preco,$quantidade,$id]);
}
public function excluirP($id){
global $pdo;
$stmt = $pdo->prepare("DELETE FROM produtos WHERE id=?");
return $stmt->execute([$id]);
}
}