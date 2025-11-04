<?php
// Define o título da página
$title = isset($venda) ? "Editar Venda" : "Criar Venda";
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <h1><?= $title ?></h1>

    <form class="crud-form" method="POST" action="<?= isset($venda) ? '/Programacao-Web-PHP/avaliacao/api/vendas/atualizar' : '/Programacao-Web-PHP/avaliacao/api/vendas' ?>">

        <?php if (isset($venda)): ?>
            <input type="hidden" name="id" value="<?= $venda[0]['id'] ?>">
        <?php endif; ?>

        <h3 class="form-section-title">Itens da Venda</h3>

        <div class="venda-item-list">
            <?php foreach($produtos as $produto): ?>
                
                <div class="venda-item">
                    
                    <div class="venda-item-toggle">
                        <label>
                            <input type="checkbox" name="produtos[<?= $produto['id'] ?>][produto_id]" value="<?= $produto['id'] ?>" 
                                <?= isset($venda_itens) && isset($venda_itens[$produto['id']]) ? 'checked' : '' ?> />
                            
                            <span class="produto-nome"><?= htmlspecialchars($produto['nome']) ?></span>
                            <span class="produto-categoria">(<?= htmlspecialchars($produto['categoria_nome']) ?>)</span>
                        </label>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="qtd_<?= $produto['id'] ?>">Quantidade</label>
                            <input type="number" id="qtd_<?= $produto['id'] ?>" name="produtos[<?= $produto['id'] ?>][quantidade]" 
                                value="<?= isset($venda_itens) && isset($venda_itens[$produto['id']]) ? $venda_itens[$produto['id']]['quantidade'] : 1 ?>" min="1"/>
                        </div>
                        <div class="form-group">
                            <label for="val_<?= $produto['id'] ?>">Valor Unitário (R$)</label>
                            <input type="number" step="0.01" id="val_<?= $produto['id'] ?>" name="produtos[<?= $produto['id'] ?>][valor_unitario]" 
                                value="<?= isset($venda_itens) && isset($venda_itens[$produto['id']]) ? $venda_itens[$produto['id']]['valor_unitario'] : $produto['valor'] ?>"/>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <?= isset($venda) ? "Atualizar" : "Salvar" ?>
            </button>
            <a href="/Programacao-Web-PHP/avaliacao/vendas" class="btn-cancel">Voltar</a>
        </div>
    </form>

</div>