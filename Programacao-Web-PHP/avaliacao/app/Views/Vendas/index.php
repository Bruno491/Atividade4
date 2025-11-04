<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css"> 
</head>
<?php
$title = 'Vendas'; 
?>

<div class="crud-container">
    <h1><?= $title ?></h1>

    <form action="/Programacao-Web-PHP/avaliacao/vendas/criar" class="btn-create-container">  
        <button type="submit">Adicionar Venda</button>
    </form>

    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">ID</th> 
                <th>Data da Venda</th>
                <th style="width: 140px;">Ações</th> </tr>
        </thead>
        <tbody>
            <?php foreach($vendas as $venda): ?>
                <tr>
                    <td class="text-center"><?= $venda['id'] ?></td>
                    <td><?= $venda['data_venda'] ?></td> <td>
                        <a href="/Programacao-Web-PHP/avaliacao/vendas/ver?id=<?= $venda['id'] ?>" class="btn-action btn-ver">Ver</a>
                        
                        <form action="/Programacao-Web-PHP/avaliacao/api/vendas/deletar" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $venda['id'] ?>"/>
                            <button type="submit" class="btn-action btn-excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>