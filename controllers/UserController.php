<?php

require_once __DIR__ . '/../services/UserService.php';
require_once __DIR__ . '/../services/CepService.php';
require_once __DIR__ . '/../entities/User.php';

class UserController {
    private $userService;
    private $cepService;

    public function __construct() {
        $this->userService = new UserService();
        $this->cepService = new CepService();
    }

    private function sanitizarEntrada($data) {
        return array_map(function($value) {
            return is_string($value) ? trim($value) : $value;
        }, $data);
    }

    public function cadastrar() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                http_response_code(405);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
                return;
            }

            $dados = $this->sanitizarEntrada($_POST);
            
            $nome = $dados['nome'] ?? '';
            $email = $dados['email'] ?? '';
            $telefone = $dados['telefone'] ?? '';
            $cep = $dados['cep'] ?? '';
            $numero = $dados['numero'] ?? '';
            $complemento = $dados['complemento'] ?? '';

            if (empty($nome) || empty($email) || empty($cep)) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha os campos obrigatórios']);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Email inválido']);
                return;
            }

            $dadosCep = $this->cepService->consultarCep($cep);

            if ($dadosCep['erro']) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => $dadosCep['mensagem']]);
                return;
            }

            $user = new User();
            $user->setNome($nome);
            $user->setEmail($email);
            $user->setTelefone($telefone);
            $user->setCep($dadosCep['cep']);
            $user->setEndereco($dadosCep['logradouro']);
            $user->setNumero($numero);
            $user->setComplemento($complemento);
            $user->setBairro($dadosCep['bairro']);
            $user->setCidade($dadosCep['localidade']);
            $user->setEstado($dadosCep['uf']);

            $resultado = $this->userService->criar($user);
            
            $httpCode = $resultado['sucesso'] ? 201 : 400;
            http_response_code($httpCode);
            echo json_encode($resultado);

        } catch (Exception $e) {
            error_log("Erro no cadastro: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno do servidor']);
        }
    }

    public function atualizar() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'])) {
                http_response_code(405);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
                return;
            }

            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido']);
                return;
            }

            if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
                parse_str(file_get_contents("php://input"), $_POST);
            }

            $dados = $this->sanitizarEntrada($_POST);
            
            $nome = $dados['nome'] ?? '';
            $email = $dados['email'] ?? '';
            $telefone = $dados['telefone'] ?? '';
            $cep = $dados['cep'] ?? '';
            $numero = $dados['numero'] ?? '';
            $complemento = $dados['complemento'] ?? '';

            if (empty($nome) || empty($email) || empty($cep)) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Preencha os campos obrigatórios']);
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Email inválido']);
                return;
            }

            $dadosCep = $this->cepService->consultarCep($cep);

            if ($dadosCep['erro']) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => $dadosCep['mensagem']]);
                return;
            }

            $user = new User();
            $user->setNome($nome);
            $user->setEmail($email);
            $user->setTelefone($telefone);
            $user->setCep($dadosCep['cep']);
            $user->setEndereco($dadosCep['logradouro']);
            $user->setNumero($numero);
            $user->setComplemento($complemento);
            $user->setBairro($dadosCep['bairro']);
            $user->setCidade($dadosCep['localidade']);
            $user->setEstado($dadosCep['uf']);

            $resultado = $this->userService->atualizar($id, $user);
            
            $httpCode = $resultado['sucesso'] ? 200 : 400;
            http_response_code($httpCode);
            echo json_encode($resultado);

        } catch (Exception $e) {
            error_log("Erro na atualização: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno do servidor']);
        }
    }

    public function excluir() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if (!in_array($_SERVER['REQUEST_METHOD'], ['DELETE', 'POST'])) {
                http_response_code(405);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
                return;
            }

            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido']);
                return;
            }

            $resultado = $this->userService->excluir($id);
            
            $httpCode = $resultado['sucesso'] ? 200 : 400;
            http_response_code($httpCode);
            echo json_encode($resultado);

        } catch (Exception $e) {
            error_log("Erro na exclusão: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro interno do servidor']);
        }
    }

    public function consultarCep() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                echo json_encode(['erro' => true, 'mensagem' => 'Método não permitido']);
                return;
            }

            $cep = isset($_GET['cep']) ? trim($_GET['cep']) : '';
            
            if (empty($cep)) {
                http_response_code(400);
                echo json_encode(['erro' => true, 'mensagem' => 'CEP não informado']);
                return;
            }

            $cep = preg_replace('/[^0-9]/', '', $cep);

            if (strlen($cep) !== 8) {
                http_response_code(400);
                echo json_encode(['erro' => true, 'mensagem' => 'CEP deve conter 8 dígitos']);
                return;
            }

            $resultado = $this->cepService->consultarCep($cep);
            
            $httpCode = $resultado['erro'] ? 404 : 200;
            http_response_code($httpCode);
            echo json_encode($resultado);

        } catch (Exception $e) {
            error_log("Erro na consulta de CEP: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['erro' => true, 'mensagem' => 'Erro ao consultar CEP']);
        }
    }

    public function listar() {
        header('Content-Type: application/json; charset=utf-8');
        
        try {
            $usuarios = $this->userService->listarTodos();
            $dados = [];

            foreach ($usuarios as $user) {
                $dados[] = [
                    'id' => $user->getId(),
                    'nome' => $user->getNome(),
                    'email' => $user->getEmail(),
                    'telefone' => $user->getTelefone(),
                    'cep' => $user->getCep(),
                    'endereco' => $user->getEndereco(),
                    'numero' => $user->getNumero(),
                    'complemento' => $user->getComplemento(),
                    'bairro' => $user->getBairro(),
                    'cidade' => $user->getCidade(),
                    'estado' => $user->getEstado(),
                    'created_at' => $user->getCreatedAt()
                ];
            }

            echo json_encode(['sucesso' => true, 'usuarios' => $dados]);

        } catch (Exception $e) {
            error_log("Erro ao listar usuários: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao carregar usuários']);
        }
    }

    public function buscar() {
        header('Content-Type: application/json; charset=utf-8');

        try {
            if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
                http_response_code(405);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Método não permitido']);
                return;
            }

            $id = isset($_GET['id']) ? intval($_GET['id']) : 0;

            if ($id <= 0) {
                http_response_code(400);
                echo json_encode(['sucesso' => false, 'mensagem' => 'ID inválido']);
                return;
            }

            $user = $this->userService->buscarPorId($id);

            if (!$user) {
                http_response_code(404);
                echo json_encode(['sucesso' => false, 'mensagem' => 'Usuário não encontrado']);
                return;
            }

            $dados = [
                'id' => $user->getId(),
                'nome' => $user->getNome(),
                'email' => $user->getEmail(),
                'telefone' => $user->getTelefone(),
                'cep' => $user->getCep(),
                'endereco' => $user->getEndereco(),
                'numero' => $user->getNumero(),
                'complemento' => $user->getComplemento(),
                'bairro' => $user->getBairro(),
                'cidade' => $user->getCidade(),
                'estado' => $user->getEstado(),
                'created_at' => $user->getCreatedAt()
            ];

            echo json_encode(['sucesso' => true, 'usuario' => $dados]);

        } catch (Exception $e) {
            error_log("Erro ao buscar usuário: " . $e->getMessage());
            http_response_code(500);
            echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao buscar usuário']);
        }
    }
}