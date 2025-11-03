<?php
session_start();

// Verificar se há dados do currículo na sessão
if (!isset($_SESSION['curriculo'])) {
    header('Location: index.php');
    exit;
}

$curriculo = $_SESSION['curriculo'];
$dados = $curriculo['dados_pessoais'];

// Verificar se os dados essenciais estão presentes
if (empty($dados['nome']) || empty($dados['email']) || empty($dados['telefone'])) {
    unset($_SESSION['curriculo']);
    header('Location: index.php');
    exit;
}

$experiencias = $curriculo['experiencias'];
$formacoes = $curriculo['formacoes'];
$habilidades = $curriculo['habilidades'];
$idiomas = $curriculo['idiomas'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currículo - <?php echo $dados['nome']; ?></title>
    <link rel="stylesheet" href="css/style.css">
    <style>
        body {
            background: #f5f5f5;
            padding: 20px;
        }
        
        .action-buttons {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .action-buttons button,
        .action-buttons a {
            margin: 0 10px;
        }
        
        .btn-link {
            background: #6c757d;
            color: white;
            text-decoration: none;
            padding: 15px 40px;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s ease;
        }
        
        .btn-link:hover {
            background: #5a6268;
            transform: translateY(-2px);
        }

        @media print {
            .action-buttons {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="action-buttons">
        <button onclick="window.print()" class="print-button">🖨️ Imprimir / Salvar PDF</button>
        <a href="index.php" class="btn-link">← Voltar ao Formulário</a>
    </div>

    <div class="curriculo-container">
        <!-- Cabeçalho do Currículo -->
        <div class="curriculo-header">
            <h1><?php echo $dados['nome']; ?></h1>
            <div class="contato">
                <?php if (!empty($dados['email'])): ?>
                    📧 <?php echo $dados['email']; ?><br>
                <?php endif; ?>
                
                <?php if (!empty($dados['telefone'])): ?>
                    📱 <?php echo $dados['telefone']; ?><br>
                <?php endif; ?>
                
                <?php if (!empty($dados['endereco']) || !empty($dados['cidade'])): ?>
                    📍 
                    <?php 
                    $localizacao = array_filter([$dados['endereco'], $dados['cidade']]);
                    echo implode(', ', $localizacao); 
                    ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Objetivo Profissional -->
        <?php if (!empty($dados['objetivo'])): ?>
        <div class="curriculo-section">
            <h2>💼 Objetivo Profissional</h2>
            <p><?php echo nl2br($dados['objetivo']); ?></p>
        </div>
        <?php endif; ?>

        <!-- Experiências Profissionais -->
        <?php if (!empty($experiencias)): ?>
        <div class="curriculo-section">
            <h2>💻 Experiência Profissional</h2>
            <?php foreach ($experiencias as $exp): ?>
            <div class="experiencia-block">
                <h3>
                    <?php echo $exp['cargo']; ?>
                    <?php if (!empty($exp['empresa'])): ?>
                        - <?php echo $exp['empresa']; ?>
                    <?php endif; ?>
                </h3>
                <?php if (!empty($exp['inicio']) || !empty($exp['fim'])): ?>
                <div class="periodo">
                    <?php 
                    $periodo = array_filter([$exp['inicio'], $exp['fim']]);
                    echo implode(' - ', $periodo); 
                    ?>
                </div>
                <?php endif; ?>
                <?php if (!empty($exp['descricao'])): ?>
                <p><?php echo nl2br($exp['descricao']); ?></p>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Formação Acadêmica -->
        <?php if (!empty($formacoes)): ?>
        <div class="curriculo-section">
            <h2>🎓 Formação Acadêmica</h2>
            <?php foreach ($formacoes as $form): ?>
            <div class="formacao-block">
                <h3>
                    <?php echo $form['curso']; ?>
                    <?php if (!empty($form['instituicao'])): ?>
                        - <?php echo $form['instituicao']; ?>
                    <?php endif; ?>
                </h3>
                <div class="periodo">
                    <?php 
                    $info = array_filter([$form['ano'], $form['status']]);
                    echo implode(' - ', $info); 
                    ?>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Habilidades -->
        <?php if (!empty($habilidades)): ?>
        <div class="curriculo-section">
            <h2>🛠️ Habilidades</h2>
            <div class="habilidades-list">
                <?php foreach ($habilidades as $habilidade): ?>
                    <span class="habilidade-tag"><?php echo $habilidade; ?></span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>

        <!-- Idiomas -->
        <?php if (!empty($idiomas)): ?>
        <div class="curriculo-section">
            <h2>🌐 Idiomas</h2>
            <div class="idiomas-list">
                <?php foreach ($idiomas as $idioma): ?>
                    <span class="idioma-tag">
                        <?php echo $idioma['nome'] . ' - ' . $idioma['nivel']; ?>
                    </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>
</body>
</html>
