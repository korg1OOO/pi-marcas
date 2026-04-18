<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Editar Marca</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

</head>

<body>

    <div class="container">



        <div class="d-flex mt-5">

            <!-- CONTEÚDO -->
            <main class="flex-fill content">

                <!-- TÍTULO + VOLTAR -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Editar Marca</h2>
                    <a href="<?= URL_BASE ?>/marcas" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Voltar
                    </a>
                </div>

                <!-- CARD COM FORMULÁRIO -->
                <div class="card shadow-sm">
                    <div class="card-body p-4">

                        <form action="<?= URL_BASE ?>/marcas/atualizar" method="post" enctype="multipart/form-data">

                            <input type="hidden" name="id" value="<?= $marca['id'] ?? '' ?>">
                            
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="nome" class="form-label">Nome</label>
                                    <input type="text" class="form-control" id="nome" name="nome" value="<?= $marca['nome'] ?? '' ?>">
                                    <?php if (isset($erros['nome'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['nome'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-6">
                                    <label for="tipo" class="form-label">Tipo de Marca</label>
                                    <select class="form-select" id="tipo" name="tipo">
                                        <option value="Nominativa" <?= (isset($marca['tipo']) && $marca['tipo'] == 'Nominativa') ? 'selected' : '' ?>>Nominativa</option>
                                        <option value="Figurativa" <?= (isset($marca['tipo']) && $marca['tipo'] == 'Figurativa') ? 'selected' : '' ?>>Figurativa</option>
                                        <option value="Mista" <?= (isset($marca['tipo']) && $marca['tipo'] == 'Mista') ? 'selected' : '' ?>>Mista</option>
                                        <option value="Tridimensional" <?= (isset($marca['tipo']) && $marca['tipo'] == 'Tridimensional') ? 'selected' : '' ?>>Tridimensional</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="natureza" class="form-label">Natureza</label>
                                    <select class="form-select" id="natureza" name="natureza">
                                        <option value="Produto" <?= (isset($marca['natureza']) && $marca['natureza'] == 'Produto') ? 'selected' : '' ?>>Produto</option>
                                        <option value="Serviço" <?= (isset($marca['natureza']) && $marca['natureza'] == 'Serviço') ? 'selected' : '' ?>>Serviço</option>
                                        <option value="Coletiva" <?= (isset($marca['natureza']) && $marca['natureza'] == 'Coletiva') ? 'selected' : '' ?>>Coletiva</option>
                                        <option value="Certificação" <?= (isset($marca['natureza']) && $marca['natureza'] == 'Certificação') ? 'selected' : '' ?>>Certificação</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label for="classe_nice" class="form-label">Classe Nice</label>
                                    <input type="text" class="form-control" id="classe_nice" name="classe_nice" value="<?= $marca['classe_nice'] ?? '' ?>" maxlength="2">
                                    <?php if (isset($erros['classe_nice'])): ?>
                                        <div class="text-danger">
                                            <?= $erros['classe_nice'] ?>
                                        </div>
                                    <?php endif; ?>
                                </div>

                                <div class="col-md-12">
                                    <label for="titular" class="form-label">Titular</label>
                                    <input type="text" class="form-control" id="titular" name="titular" value="<?= $marca['titular'] ?? '' ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="data_deposito" class="form-label">Data de Depósito</label>
                                    <input type="date" class="form-control" id="data_deposito" name="data_deposito" value="<?= $marca['data_deposito'] ?? '' ?>">
                                </div>

                                <div class="col-md-6">
                                    <label for="status" class="form-label">Status</label>
                                    <select class="form-select" id="status" name="status">
                                        <option value="Em análise" <?= (isset($marca['status']) && $marca['status'] == 'Em análise') ? 'selected' : '' ?>>Em análise</option>
                                        <option value="Registrada" <?= (isset($marca['status']) && $marca['status'] == 'Registrada') ? 'selected' : '' ?>>Registrada</option>
                                        <option value="Indeferida" <?= (isset($marca['status']) && $marca['status'] == 'Indeferida') ? 'selected' : '' ?>>Indeferida</option>
                                        <option value="Cancelada" <?= (isset($marca['status']) && $marca['status'] == 'Cancelada') ? 'selected' : '' ?>>Cancelada</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label for="descricao" class="form-label">Descrição dos Produtos/Serviços</label>
                                    <textarea class="form-control" id="descricao" name="descricao" rows="4"><?= $marca['descricao'] ?? '' ?></textarea>
                                </div>

                                <div class="col-12">
                                    <label for="observacoes" class="form-label">Observações</label>
                                    <textarea class="form-control" id="observacoes" name="observacoes" rows="3"><?= $marca['observacoes'] ?? '' ?></textarea>
                                </div>

                                <div class="col-md-6">
                                    <label for="imagem" class="form-label">Logo da Marca</label>
                                    <input type="file" class="form-control" id="imagem" name="imagem" accept="image/*">
                                </div>
                            </div>

                            <!-- Botão Salvar -->
                            <div class="mt-4 d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary px-4">
                                    <i class="bi bi-check-circle"></i> Salvar
                                </button>
                            </div>

                        </form>

                    </div>
                </div>

            </main>
        </div>

    </div>


    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>