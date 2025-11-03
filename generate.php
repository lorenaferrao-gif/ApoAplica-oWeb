<?php
// Iniciar sessão para armazenar dados temporariamente
session_start();

// Verificar se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Função para sanitizar dados
function sanitize($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

// Array para armazenar erros de validação
$erros = [];

// Coletar e validar dados pessoais
$nome = sanitize($_POST['nome'] ?? '');
$email = sanitize($_POST['email'] ?? '');
$telefone = sanitize($_POST['telefone'] ?? '');

// Validação de campos obrigatórios
if (empty($nome)) {
    $erros[] = 'O campo Nome Completo é obrigatório.';
}

if (empty($email)) {
    $erros[] = 'O campo E-mail é obrigatório.';
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $erros[] = 'O e-mail informado não é válido.';
}

if (empty($telefone)) {
    $erros[] = 'O campo Telefone é obrigatório.';
}

// Se houver erros, armazenar na sessão e redirecionar de volta
if (!empty($erros)) {
    $_SESSION['erros'] = $erros;
    $_SESSION['form_data'] = $_POST;
    header('Location: index.php');
    exit;
}

$dadosPessoais = [
    'nome' => $nome,
    'email' => $email,
    'telefone' => $telefone,
    'endereco' => sanitize($_POST['endereco'] ?? ''),
    'cidade' => sanitize($_POST['cidade'] ?? ''),
    'objetivo' => sanitize($_POST['objetivo'] ?? '')
];

// Coletar experiências profissionais
$experiencias = [];
if (isset($_POST['exp_cargo']) && is_array($_POST['exp_cargo'])) {
    for ($i = 0; $i < count($_POST['exp_cargo']); $i++) {
        $cargo = sanitize($_POST['exp_cargo'][$i] ?? '');
        $empresa = sanitize($_POST['exp_empresa'][$i] ?? '');
        
        // Só adiciona se tiver pelo menos cargo ou empresa preenchido
        if (!empty($cargo) || !empty($empresa)) {
            $experiencias[] = [
                'cargo' => $cargo,
                'empresa' => $empresa,
                'inicio' => sanitize($_POST['exp_inicio'][$i] ?? ''),
                'fim' => sanitize($_POST['exp_fim'][$i] ?? ''),
                'descricao' => sanitize($_POST['exp_descricao'][$i] ?? '')
            ];
        }
    }
}

// Coletar formações acadêmicas
$formacoes = [];
if (isset($_POST['form_curso']) && is_array($_POST['form_curso'])) {
    for ($i = 0; $i < count($_POST['form_curso']); $i++) {
        $curso = sanitize($_POST['form_curso'][$i] ?? '');
        $instituicao = sanitize($_POST['form_instituicao'][$i] ?? '');
        
        // Só adiciona se tiver pelo menos curso ou instituição preenchido
        if (!empty($curso) || !empty($instituicao)) {
            $formacoes[] = [
                'curso' => $curso,
                'instituicao' => $instituicao,
                'ano' => sanitize($_POST['form_ano'][$i] ?? ''),
                'status' => sanitize($_POST['form_status'][$i] ?? 'Concluído')
            ];
        }
    }
}

// Coletar habilidades
$habilidades = [];
if (isset($_POST['habilidades']) && is_array($_POST['habilidades'])) {
    foreach ($_POST['habilidades'] as $habilidade) {
        $hab = sanitize($habilidade);
        if (!empty($hab)) {
            $habilidades[] = $hab;
        }
    }
}

// Coletar idiomas
$idiomas = [];
if (isset($_POST['idioma_nome']) && is_array($_POST['idioma_nome'])) {
    for ($i = 0; $i < count($_POST['idioma_nome']); $i++) {
        $nome = sanitize($_POST['idioma_nome'][$i] ?? '');
        
        if (!empty($nome)) {
            $idiomas[] = [
                'nome' => $nome,
                'nivel' => sanitize($_POST['idioma_nivel'][$i] ?? 'Básico')
            ];
        }
    }
}

// Armazenar dados na sessão
$_SESSION['curriculo'] = [
    'dados_pessoais' => $dadosPessoais,
    'experiencias' => $experiencias,
    'formacoes' => $formacoes,
    'habilidades' => $habilidades,
    'idiomas' => $idiomas
];

// Limpar dados do formulário antigo e erros
unset($_SESSION['form_data']);
unset($_SESSION['erros']);

// Redirecionar para a página de exibição do currículo
header('Location: curriculo.php');
exit;
?>
