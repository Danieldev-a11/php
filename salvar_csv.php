<?php

// Diretório onde os currículos serão salvos
$uploadDir = __DIR__ . 'uploads/';

// Nome do arquivo CSV onde os dados serão guardados
$csvFile = __DIR__ . '/curriculos.csv';

// Cria o diretório de uploads caso ele não exista
if (!is_dir($uploadDir)) {
    mkdir($uploadDir,0755,true);
}

function respostaHTML($titulo, $mensagem) {
    echo "<!doctype html><html lang='pt-BR'><head><meta charset='utf-8'>";
    echo "<title>$titulo</title>";
    echo "<style>
        body {font-family: Arial, sans-serif; background:#111; color:#fff; padding:30px;}
        .box {background:#222; padding:25px; border-radius:10px; max-width:600px; margin:auto;}
        a {color:#ffcc00; text-decoration:none;}
        h2 {color:#ffcc00;}
    </style>";
    echo "</head><body><div class='box'><h2>$titulo</h2><p>$mensagem</p><p><a href='index.html'>&larr; Voltar</a></p></div></body></html>";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respostaHTML('Erro', 'Acesso inválido.');
}

$nome  = isset($_POST['nome']) ? trim($_POST['nome']) : '';
$email = isset($_POST['email']) ? trim($_POST['email']) : '';

if ($nome === '' || $email === '') {
    respostaHTML('Erro', 'Preencha todos os campos obrigatórios.');
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respostaHTML('Erro', 'Informe um e-mail válido.');
}

$arquivoSubido = false;
$nomeArquivoFinal = '';

if (isset($_FILES['curriculo']) && $_FILES['curriculo']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['curriculo'];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        respostaHTML('Erro', 'Falha no upload do arquivo.');
    }

    $extPermitidas = ['pdf', 'doc', 'docx'];
    $extensao = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (!in_array($extensao, $extPermitidas)) {
        respostaHTML('Erro', 'Tipo de arquivo não permitido.');
    }

    $nomeArquivoFinal = uniqid('cv_') . '.' . $extensao;
    $destino = $uploadDir . $nomeArquivoFinal;

    if (!move_uploaded_file($file['tmp_name'], $destino)) {
        respostaHTML('Erro', 'Não foi possível salvar o arquivo.');
    }

    $arquivoSubido = true;
}

$fp = fopen($csvFile, 'a');
if (filesize($csvFile) === 0) {
    fputcsv($fp, ['Nome', 'E-mail', 'Arquivo', 'Data']);
}

fputcsv($fp, [
    $nome,
    $email,
    $arquivoSubido ? $nomeArquivoFinal : 'Nenhum arquivo',
    date('d/m/Y H:i:s')
]);
fclose($fp);

if ($arquivoSubido) {
    respostaHTML('Currículo recebido ✅', "Obrigado, <strong>" . htmlspecialchars($nome) . "</strong>! Seu currículo foi salvo com sucesso.");
} else {
    respostaHTML('Dados recebidos ✅', "Obrigado, <strong>" . htmlspecialchars($nome) . "</strong>! Recebemos seus dados (sem anexo).");
}

// Caminho onde o arquivo será salvo
$arquivoCSV = 'curriculos.csv'; // pode mudar o nome se quiser

// Abre (ou cria) o arquivo para adicionar no final
$fp = fopen($arquivoCSV, 'a'); // "a" = append (adiciona sem apagar o que já tem)

// Escreve os dados no arquivo CSV
fputcsv($fp, [
    $nome,
    $email,
    $arquivoSubido ? $nomeArquivoFinal : 'Nenhum arquivo',
    date('d/m/Y H:i:s')
]);

fclose($fp);
?>
