<?php

class User {
    private $id;
    private $nome;
    private $email;
    private $telefone;
    private $cep;
    private $endereco;
    private $numero;
    private $complemento;
    private $bairro;
    private $cidade;
    private $estado;
    private $created_at;

    // Getters
    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getEmail() { return $this->email; }
    public function getTelefone() { return $this->telefone; }
    public function getCep() { return $this->cep; }
    public function getEndereco() { return $this->endereco; }
    public function getNumero() { return $this->numero; }
    public function getComplemento() { return $this->complemento; }
    public function getBairro() { return $this->bairro; }
    public function getCidade() { return $this->cidade; }
    public function getEstado() { return $this->estado; }
    public function getCreatedAt() { return $this->created_at; }

    // Setters
    public function setId($id) { $this->id = $id; }
    public function setNome($nome) { $this->nome = $nome; }
    public function setEmail($email) { $this->email = $email; }
    public function setTelefone($telefone) { $this->telefone = $telefone; }
    public function setCep($cep) { $this->cep = $cep; }
    public function setEndereco($endereco) { $this->endereco = $endereco; }
    public function setNumero($numero) { $this->numero = $numero; }
    public function setComplemento($complemento) { $this->complemento = $complemento; }
    public function setBairro($bairro) { $this->bairro = $bairro; }
    public function setCidade($cidade) { $this->cidade = $cidade; }
    public function setEstado($estado) { $this->estado = $estado; }
    public function setCreatedAt($created_at) { $this->created_at = $created_at; }
}