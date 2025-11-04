<?php
// Define o título da página
$title = 'Detalhes da Categoria';
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <?php if(empty($categoria)): ?>
        <h1>Categoria Não Encontrada!</h1>
        <p>O ID solicitado não existe ou foi removido.</p>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/categorias" class="btn-cancel">Voltar</a>
        </div>

    <?php else: ?>
        <?php $cat = $categoria[0]; ?>

        <h1><?= $title ?> #<?= $cat['id'] ?></h1>

        <div class="crud-details">
            <div class="detail-item">
                <span class="label">Nome:</span>
                <span class="value"><?= htmlspecialchars($cat['nome']) ?></span>
            </div>
        </div>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/categorias" class="btn-cancel">Voltar</a>
        </div>

    <?php endif; ?>
    
</div>