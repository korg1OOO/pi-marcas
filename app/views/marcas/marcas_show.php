<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Projeto Integrador • Dados da Marca</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body>

    <div class="container py-5">

        <?php if (isset($marca)): ?>
            <!-- TÍTULO + VOLTAR -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">Detalhes da Marca</h2>
                <a href="<?= URL_BASE ?>/marcas" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left"></i> Voltar para Lista
                </a>
            </div>

            <div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="bg-light rounded d-flex align-items-center justify-content-center border" style="aspect-ratio: 1/1; overflow: hidden;">
                    <?php if (!empty($marca['imagem'])): ?>
                        <img src="<?= URL_BASE ?>/uploads/<?= $marca['imagem'] ?>" alt="<?= $marca['nome'] ?>" class="img-fluid w-100 h-100" style="object-fit: cover;">
                    <?php else: ?>
                        <div class="text-center text-muted">
                            <i class="bi bi-building" style="font-size: 5rem;"></i>
                            <p class="mb-0">Sem logo</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-md-8">
                <div class="mb-3">
                    <h3 class="mb-0 text-primary"><?= $marca['nome'] ?></h3>
                    <p class="text-muted"><i class="bi bi-person-fill"></i> <?= $marca['titular'] ?? 'Não informado' ?></p>
                </div>

                <hr class="my-4">

                <div class="row g-3">
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Tipo</small>
                        <span class="fw-bold"><?= $marca['tipo'] ?? 'Não informado' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Natureza</small>
                        <span class="fw-bold"><?= $marca['natureza'] ?? 'Não informada' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Classe Nice</small>
                        <span class="fw-bold"><?= $marca['classe_nice'] ?? 'Não informada' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Status</small>
                        <span class="fw-bold"><?= $marca['status'] ?? 'Não informado' ?></span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Data de Depósito</small>
                        <span class="fw-bold">
                            <?php 
                                if (!empty($marca['data_deposito']) && $marca['data_deposito'] !== '0000-00-00') {
                                    echo date('d/m/Y', strtotime($marca['data_deposito']));
                                } else {
                                    echo 'Não informada';
                                }
                                ?>
                        </span>
                    </div>
                    <div class="col-sm-6">
                        <small class="text-muted d-block uppercase text-xs">Titular</small>
                        <span class="fw-bold"><?= $marca['titular'] ?? 'Não informado' ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
        <?php else: ?>
            <div class="alert alert-warning shadow-sm" role="alert">
                <i class="bi bi-exclamation-triangle-fill"></i> Marca não encontrada.
                <div class="mt-3">
                    <a href="<?= URL_BASE ?>/marcas" class="btn btn-warning">Voltar para Lista</a>
                </div>
            </div>
        <?php endif; ?>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>