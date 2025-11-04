<?php
$title = isset($produto) ? "Editar Produto" : "Adicionar Produto";
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <h1><?= $title ?></h1>

    <form class="crud-form" method="POST" action="<?= isset($produto) ? '/Programacao-Web-PHP/avaliacao/api/produtos/atualizar' : '/Programacao-Web-PHP/avaliacao/api/produtos' ?>">
        
        <?php if (isset($produto)): ?>
            <input type="hidden" name="id" value="<?= $produto[0]['id'] ?>">
        <?php endif; ?>

        <div class="form-group">
            <label for="nome">Nome</label>
            <input type="text" id="nome" name="nome" value="<?= isset($produto) ? htmlspecialchars($produto[0]['nome']) : '' ?>" required />
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="qtd">Quantidade</label>
                <input type="number" id="qtd" name="qtd" value="<?= isset($produto) ? $produto[0]['quantidade'] : '' ?>" required />
            </div>
            <div class="form-group">
                <label for="valor">Valor (R$)</label>
                <input type="number" id="valor" step="0.01" name="valor" value="<?= isset($produto) ? $produto[0]['valor'] : '' ?>" placeholder="19.99" required />
            </div>
        </div>

        <div class="form-group">
            <label for="categoria_id">Categoria</label>
            <select id="categoria_id" name="categoria_id" required>
                <option value="" disabled <?= !isset($produto) ? 'selected' : '' ?>>Selecione uma categoria</option>
                <?php foreach($categorias as $cat): ?>
                    <option value="<?= $cat['id'] ?>" <?= isset($produto) && $produto[0]['categoria_id'] == $cat['id'] ? 'selected' : '' ?>>
                        <?= $cat['nome'] ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <?= isset($produto) ? "Atualizar" : "Salvar" ?>
            </button>
            
            <a href="/Programacao-Web-PHP/avaliacao/produtos" class="btn-cancel">Voltar</a>
        </div>
    </form>

</div>