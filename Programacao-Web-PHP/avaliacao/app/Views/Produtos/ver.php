<?php
// Define o título da página
$title = 'Detalhes do Produto';
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <?php if(!$produto): ?>
        <h1>Produto Não Encontrado!</h1>
        <p>O ID solicitado não existe ou foi removido.</p>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/produtos" class="btn-cancel">Voltar</a>
        </div>

    <?php else: ?>
        <h1><?= $title ?> #<?= $produto[0]['id'] ?></h1>

        <div class="crud-details">
            <div class="detail-item">
                <span class="label">Nome:</span>
                <span class="value"><?= htmlspecialchars($produto[0]['nome']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Categoria:</span>
                <span class="value"><?= htmlspecialchars($produto[0]['categoria_nome']) ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Quantidade:</span>
                <span class="value"><?= $produto[0]['quantidade'] ?></span>
            </div>
            <div class="detail-item">
                <span class="label">Valor:</span>
                <span class="value"><?= "R$ " . number_format($produto[0]['valor'], 2, ',', '.') ?></span>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/produtos" class="btn-cancel">Voltar</a>
        </div>

    <?php endif; ?>
    
</div>