<?php
// Define o título da página com base na existência da variável $categoria
$title = isset($categoria) ? "Editar Categoria" : "Criar Categoria";
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <h1><?= $title ?></h1>

    <form class="crud-form" method="POST" action="<?= isset($categoria)? '/Programacao-Web-PHP/avaliacao/api/categorias/atualizar': '/Programacao-Web-PHP/avaliacao/api/categorias' ?>">

        <?php if (isset($categoria)): ?>
            <input type="hidden" name="id" value="<?= $categoria[0]['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nome">Nome da Categoria</label>
            <input 
                type="text" 
                id="nome" 
                name="nome" 
                value="<?= isset($categoria) ? htmlspecialchars($categoria[0]['nome']) : '' ?>" 
                required 
            />
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <?= isset($categoria)? "Atualizar": "Salvar" ?>
            </button>
            
            <a href="/Programacao-Web-PHP/avaliacao/categorias" class="btn-cancel">Voltar</a>
        </div>
    </form>

</div>