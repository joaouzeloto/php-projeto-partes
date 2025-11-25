<?php

class CepService {
    
    private $apiUrl = "https://viacep.com.br/ws/";
    
    public function consultarCep($cep) {
        $cep = preg_replace('/[^0-9]/', '', $cep);
        
        if (strlen($cep) != 8) {
            return ['erro' => true, 'mensagem' => 'CEP inválido'];
        }

        // Valida CEPs sequenciais inválidos (00000000, 11111111, etc)
        if (preg_match('/^(\d)\1{7}$/', $cep)) {
            return ['erro' => true, 'mensagem' => 'CEP inválido'];
        }

        $url = $this->apiUrl . "{$cep}/json/";
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 5);
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($curlError) {
            error_log("Erro cURL ao consultar CEP {$cep}: {$curlError}");
            return ['erro' => true, 'mensagem' => 'Erro ao consultar CEP'];
        }

        if ($httpCode !== 200) {
            error_log("Erro HTTP {$httpCode} ao consultar CEP {$cep}");
            return ['erro' => true, 'mensagem' => 'Erro ao consultar CEP'];
        }

        $data = json_decode($response, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            error_log("Erro ao decodificar JSON do CEP {$cep}: " . json_last_error_msg());
            return ['erro' => true, 'mensagem' => 'Erro ao processar resposta do CEP'];
        }

        if (isset($data['erro']) && $data['erro'] === true) {
            return ['erro' => true, 'mensagem' => 'CEP não encontrado'];
        }

        $camposObrigatorios = ['cep', 'logradouro', 'bairro', 'localidade', 'uf'];
        foreach ($camposObrigatorios as $campo) {
            if (!isset($data[$campo])) {
                error_log("Campo {$campo} ausente na resposta do CEP {$cep}");
                return ['erro' => true, 'mensagem' => 'Resposta incompleta da API'];
            }
        }

        return [
            'erro' => false,
            'cep' => $this->formatarCep($data['cep']),
            'logradouro' => trim($data['logradouro']),
            'complemento' => isset($data['complemento']) ? trim($data['complemento']) : '',
            'bairro' => trim($data['bairro']),
            'localidade' => trim($data['localidade']),
            'uf' => strtoupper(trim($data['uf']))
        ];
    }

    private function formatarCep($cep) {
        $cep = preg_replace('/[^0-9]/', '', $cep);
        return substr($cep, 0, 5) . '-' . substr($cep, 5, 3);
    }

    public function validarCep($cep) {
        $resultado = $this->consultarCep($cep);
        return !$resultado['erro'];
    }
}