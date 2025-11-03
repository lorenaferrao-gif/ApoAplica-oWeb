<?php
session_start();
$erros = $_SESSION['erros'] ?? [];
$formData = $_SESSION['form_data'] ?? [];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerador de Currículo</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body>
    <div class="container">
        <header>
            <h1>📄 Gerador de Currículo</h1>
            <p>Preencha os campos abaixo para criar seu currículo profissional</p>
        </header>

        <?php if (!empty($erros)): ?>
        <div class="error-messages">
            <h3>⚠️ Erros encontrados:</h3>
            <ul>
                <?php foreach ($erros as $erro): ?>
                    <li><?php echo htmlspecialchars($erro); ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php 
        unset($_SESSION['erros']);
        endif; 
        ?>

        <form id="curriculoForm" action="generate.php" method="POST">
            <!-- Dados Pessoais -->
            <section class="form-section">
                <h2>Dados Pessoais</h2>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nome">Nome Completo *</label>
                        <input type="text" id="nome" name="nome" required value="<?php echo htmlspecialchars($formData['nome'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="email">E-mail *</label>
                        <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($formData['email'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="telefone">Telefone *</label>
                        <input type="tel" id="telefone" name="telefone" required value="<?php echo htmlspecialchars($formData['telefone'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="endereco">Endereço</label>
                        <input type="text" id="endereco" name="endereco" placeholder="Rua, número, bairro" value="<?php echo htmlspecialchars($formData['endereco'] ?? ''); ?>">
                    </div>
                    <div class="form-group">
                        <label for="cidade">Cidade</label>
                        <input type="text" id="cidade" name="cidade" value="<?php echo htmlspecialchars($formData['cidade'] ?? ''); ?>">
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group full-width">
                        <label for="objetivo">Objetivo Profissional</label>
                        <textarea id="objetivo" name="objetivo" rows="3" placeholder="Descreva seu objetivo profissional..."><?php echo htmlspecialchars($formData['objetivo'] ?? ''); ?></textarea>
                    </div>
                </div>
            </section>

            <!-- Experiências Profissionais -->
            <section class="form-section">
                <h2>Experiências Profissionais</h2>
                <div id="experiencias-container">
                    <div class="experiencia-item">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Cargo</label>
                                <input type="text" name="exp_cargo[]" placeholder="Ex: Desenvolvedor Web">
                            </div>
                            <div class="form-group">
                                <label>Empresa</label>
                                <input type="text" name="exp_empresa[]" placeholder="Ex: Tech Company">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Período (Início)</label>
                                <input type="text" name="exp_inicio[]" placeholder="Ex: Jan/2020">
                            </div>
                            <div class="form-group">
                                <label>Período (Fim)</label>
                                <input type="text" name="exp_fim[]" placeholder="Ex: Dez/2022 ou Atual">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group full-width">
                                <label>Descrição das Atividades</label>
                                <textarea name="exp_descricao[]" rows="2" placeholder="Descreva suas principais atividades e conquistas..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-add" id="addExperiencia">+ Adicionar Experiência</button>
            </section>

            <!-- Formação Acadêmica -->
            <section class="form-section">
                <h2>Formação Acadêmica</h2>
                <div id="formacoes-container">
                    <div class="formacao-item">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Curso</label>
                                <input type="text" name="form_curso[]" placeholder="Ex: Ciência da Computação">
                            </div>
                            <div class="form-group">
                                <label>Instituição</label>
                                <input type="text" name="form_instituicao[]" placeholder="Ex: Universidade Federal">
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group">
                                <label>Ano de Conclusão</label>
                                <input type="text" name="form_ano[]" placeholder="Ex: 2023">
                            </div>
                            <div class="form-group">
                                <label>Status</label>
                                <select name="form_status[]">
                                    <option value="Concluído">Concluído</option>
                                    <option value="Em andamento">Em andamento</option>
                                    <option value="Trancado">Trancado</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-add" id="addFormacao">+ Adicionar Formação</button>
            </section>

            <!-- Habilidades -->
            <section class="form-section">
                <h2>Habilidades</h2>
                <div id="habilidades-container">
                    <div class="habilidade-item">
                        <div class="form-row">
                            <div class="form-group full-width">
                                <input type="text" name="habilidades[]" placeholder="Ex: PHP, JavaScript, MySQL">
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-add" id="addHabilidade">+ Adicionar Habilidade</button>
            </section>

            <!-- Idiomas -->
            <section class="form-section">
                <h2>Idiomas</h2>
                <div id="idiomas-container">
                    <div class="idioma-item">
                        <div class="form-row">
                            <div class="form-group">
                                <label>Idioma</label>
                                <input type="text" name="idioma_nome[]" placeholder="Ex: Inglês">
                            </div>
                            <div class="form-group">
                                <label>Nível</label>
                                <select name="idioma_nivel[]">
                                    <option value="Básico">Básico</option>
                                    <option value="Intermediário">Intermediário</option>
                                    <option value="Avançado">Avançado</option>
                                    <option value="Fluente">Fluente</option>
                                    <option value="Nativo">Nativo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn-add" id="addIdioma">+ Adicionar Idioma</button>
            </section>

            <div class="form-actions">
                <button type="submit" class="btn-submit">Gerar Currículo</button>
                <button type="reset" class="btn-reset">Limpar Formulário</button>
            </div>
        </form>
    </div>

    <script src="js/script.js"></script>
</body>
</html>
