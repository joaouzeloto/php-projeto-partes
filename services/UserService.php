<?php

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../entities/User.php';

class UserService {
    private $conn;
    private $table = 'usuarios';

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    private function validarDados(User $user) {
        $nome = trim($user->getNome());
        if (empty($nome) || strlen($nome) < 3) {
            return ['valido' => false, 'mensagem' => 'Nome deve ter no mínimo 3 caracteres'];
        }

        $email = trim($user->getEmail());
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return ['valido' => false, 'mensagem' => 'Email inválido'];
        }

        $cep = preg_replace('/[^0-9]/', '', $user->getCep());
        if (strlen($cep) !== 8) {
            return ['valido' => false, 'mensagem' => 'CEP deve conter 8 dígitos'];
        }

        if (!empty($user->getTelefone())) {
            $telefone = preg_replace('/[^0-9]/', '', $user->getTelefone());
            if (strlen($telefone) < 10 || strlen($telefone) > 11) {
                return ['valido' => false, 'mensagem' => 'Telefone inválido'];
            }
        }

        return ['valido' => true, 'mensagem' => ''];
    }

    private function emailJaCadastrado($email, $idExcluir = null) {
        $query = "SELECT id FROM " . $this->table . " WHERE email = :email";
        
        if ($idExcluir !== null) {
            $query .= " AND id != :id";
        }

        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        
        if ($idExcluir !== null) {
            $stmt->bindParam(':id', $idExcluir);
        }

        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    public function criar(User $user) {
        try {
            $validacao = $this->validarDados($user);
            if (!$validacao['valido']) {
                return ['sucesso' => false, 'mensagem' => $validacao['mensagem']];
            }

            if ($this->emailJaCadastrado($user->getEmail())) {
                return ['sucesso' => false, 'mensagem' => 'Email já cadastrado no sistema'];
            }

            $nome = htmlspecialchars(strip_tags(trim($user->getNome())));
            $email = filter_var(trim($user->getEmail()), FILTER_SANITIZE_EMAIL);
            $telefone = preg_replace('/[^0-9]/', '', $user->getTelefone());
            $cep = preg_replace('/[^0-9]/', '', $user->getCep());
            $numero = htmlspecialchars(strip_tags(trim($user->getNumero())));
            $complemento = htmlspecialchars(strip_tags(trim($user->getComplemento())));

            $query = "INSERT INTO " . $this->table . " 
                      (nome, email, telefone, cep, endereco, numero, complemento, bairro, cidade, estado) 
                      VALUES 
                      (:nome, :email, :telefone, :cep, :endereco, :numero, :complemento, :bairro, :cidade, :estado)";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':cep', $cep);
            $stmt->bindParam(':endereco', $user->getEndereco());
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':complemento', $complemento);
            $stmt->bindParam(':bairro', $user->getBairro());
            $stmt->bindParam(':cidade', $user->getCidade());
            $stmt->bindParam(':estado', $user->getEstado());

            if ($stmt->execute()) {
                return ['sucesso' => true, 'mensagem' => 'Usuário cadastrado com sucesso!'];
            }

            return ['sucesso' => false, 'mensagem' => 'Erro ao cadastrar usuário'];

        } catch (PDOException $e) {
            error_log("Erro ao criar usuário: " . $e->getMessage());
            return ['sucesso' => false, 'mensagem' => 'Erro ao processar cadastro'];
        }
    }

    public function atualizar($id, User $user) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                return ['sucesso' => false, 'mensagem' => 'ID inválido'];
            }

            if (!$this->buscarPorId($id)) {
                return ['sucesso' => false, 'mensagem' => 'Usuário não encontrado'];
            }

            $validacao = $this->validarDados($user);
            if (!$validacao['valido']) {
                return ['sucesso' => false, 'mensagem' => $validacao['mensagem']];
            }

            if ($this->emailJaCadastrado($user->getEmail(), $id)) {
                return ['sucesso' => false, 'mensagem' => 'Email já está em uso por outro usuário'];
            }

            $nome = htmlspecialchars(strip_tags(trim($user->getNome())));
            $email = filter_var(trim($user->getEmail()), FILTER_SANITIZE_EMAIL);
            $telefone = preg_replace('/[^0-9]/', '', $user->getTelefone());
            $cep = preg_replace('/[^0-9]/', '', $user->getCep());
            $numero = htmlspecialchars(strip_tags(trim($user->getNumero())));
            $complemento = htmlspecialchars(strip_tags(trim($user->getComplemento())));

            $query = "UPDATE " . $this->table . " 
                      SET nome = :nome, email = :email, telefone = :telefone, cep = :cep, 
                          endereco = :endereco, numero = :numero, complemento = :complemento, 
                          bairro = :bairro, cidade = :cidade, estado = :estado 
                      WHERE id = :id";

            $stmt = $this->conn->prepare($query);

            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->bindParam(':nome', $nome);
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':telefone', $telefone);
            $stmt->bindParam(':cep', $cep);
            $stmt->bindParam(':endereco', $user->getEndereco());
            $stmt->bindParam(':numero', $numero);
            $stmt->bindParam(':complemento', $complemento);
            $stmt->bindParam(':bairro', $user->getBairro());
            $stmt->bindParam(':cidade', $user->getCidade());
            $stmt->bindParam(':estado', $user->getEstado());

            if ($stmt->execute()) {
                return ['sucesso' => true, 'mensagem' => 'Usuário atualizado com sucesso!'];
            }

            return ['sucesso' => false, 'mensagem' => 'Erro ao atualizar usuário'];

        } catch (PDOException $e) {
            error_log("Erro ao atualizar usuário: " . $e->getMessage());
            return ['sucesso' => false, 'mensagem' => 'Erro ao processar atualização'];
        }
    }

    public function excluir($id) {
        try {
            if (!is_numeric($id) || $id <= 0) {
                return ['sucesso' => false, 'mensagem' => 'ID inválido'];
            }

            if (!$this->buscarPorId($id)) {
                return ['sucesso' => false, 'mensagem' => 'Usuário não encontrado'];
            }

            $query = "DELETE FROM " . $this->table . " WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);

            if ($stmt->execute()) {
                return ['sucesso' => true, 'mensagem' => 'Usuário excluído com sucesso!'];
            }

            return ['sucesso' => false, 'mensagem' => 'Erro ao excluir usuário'];

        } catch (PDOException $e) {
            error_log("Erro ao excluir usuário: " . $e->getMessage());
            return ['sucesso' => false, 'mensagem' => 'Erro ao processar exclusão'];
        }
    }

    public function listarTodos() {
        try {
            $query = "SELECT * FROM " . $this->table . " ORDER BY created_at DESC";
            $stmt = $this->conn->prepare($query);
            $stmt->execute();

            $usuarios = [];
            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $user = new User();
                $user->setId($row['id']);
                $user->setNome($row['nome']);
                $user->setEmail($row['email']);
                $user->setTelefone($row['telefone']);
                $user->setCep($row['cep']);
                $user->setEndereco($row['endereco']);
                $user->setNumero($row['numero']);
                $user->setComplemento($row['complemento']);
                $user->setBairro($row['bairro']);
                $user->setCidade($row['cidade']);
                $user->setEstado($row['estado']);
                $user->setCreatedAt($row['created_at']);
                
                $usuarios[] = $user;
            }

            return $usuarios;

        } catch (PDOException $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            return [];
        }
    }

    public function buscarPorId($id) {
        try {
            // Validação crítica para prevenir SQL Injection
            if (!is_numeric($id) || $id <= 0) {
                return null;
            }

            $query = "SELECT * FROM " . $this->table . " WHERE id = :id LIMIT 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':id', $id, PDO::PARAM_INT);
            $stmt->execute();

            $row = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($row) {
                $user = new User();
                $user->setId($row['id']);
                $user->setNome($row['nome']);
                $user->setEmail($row['email']);
                $user->setTelefone($row['telefone']);
                $user->setCep($row['cep']);
                $user->setEndereco($row['endereco']);
                $user->setNumero($row['numero']);
                $user->setComplemento($row['complemento']);
                $user->setBairro($row['bairro']);
                $user->setCidade($row['cidade']);
                $user->setEstado($row['estado']);
                $user->setCreatedAt($row['created_at']);
                
                return $user;
            }

            return null;

        } catch (PDOException $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            return null;
        }
    }
}