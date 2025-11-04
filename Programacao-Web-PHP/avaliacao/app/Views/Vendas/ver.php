<?php
$title = 'Detalhes da Venda';
?>

<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css">
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/form.css">
</head>

<div class="crud-container">

    <?php if(empty($venda)): ?>
        <h1>Venda Não Encontrada!</h1>
        <p>O ID solicitado não existe ou foi removido.</p>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/vendas" class="btn-cancel">Voltar</a>
        </div>

    <?php else: ?>
        <?php $v = $venda[0]; ?>

        <h1><?= $title ?> #<?= $v['id'] ?></h1>

        <div class="crud-details">
            <div class="detail-item">
                <span class="label">Data da Venda:</span>
                <span class="value"><?= $v['data_venda'] // Idealmente formatar com data/hora ?></span>
            </div>
        </div>
        
        <h3 class="form-section-title">Itens da Venda</h3>

        <table>
            <thead>
                <tr>
                    <th>Produto</th>
                    <th class="text-center">Quantidade</th>
                    <th class="text-right">Valor Unitário</th>
                    <th class="text-right">Valor Total do Item</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                $total_venda = 0;
                foreach($itens as $item): 
                    $total_item = $item['quantidade'] * $item['valor_unitario'];
                    $total_venda += $total_item;
                ?>
                    <tr>
                        <td><?= htmlspecialchars($item['produto_nome']) ?></td>
                        <td class="text-center"><?= $item['quantidade'] ?></td>
                        <td class="text-right"><?= "R$ " . number_format($item['valor_unitario'], 2, ',', '.') ?></td>
                        <td class="text-right"><?= "R$ " . number_format($total_item, 2, ',', '.') ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="3" class="text-right">Valor Total da Venda:</th>
                    <th class="text-right"><?= "R$ " . number_format($total_venda, 2, ',', '.') ?></th>
                </tr>
            </tfoot>
        </table>
        
        <div class="form-actions">
            <a href="/Programacao-Web-PHP/avaliacao/vendas" class="btn-cancel">Voltar</a>
        </div>

    <?php endif; ?>
    
</div>