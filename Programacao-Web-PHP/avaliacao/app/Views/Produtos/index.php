<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css"> 
</head>
<?php
$title = 'Produtos'; 
?>

<div class="crud-container">
    <h1><?= $title ?></h1>
    <form action="/Programacao-Web-PHP/avaliacao/produtos/criar" class="btn-create-container">  
        <button type="submit">Adicionar Produto</button>
    </form>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">ID</th> 
                <th>Nome</th>
                <th>Categoria</th>
                <th class="text-center">Quantidade</th>
                <th class="text-right">Valor</th>
                <th>Ações</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($produtos as $item): ?>
                <tr>
                    <td class="text-center"><?= $item['id'] ?></td>

                    <td>
                        <?= $item['nome'] ?>
                    </td>
                    
                    <td><?= $item['categoria_nome'] ?></td>
                    <td class="text-center"><?= $item['quantidade'] ?></td>
                    <td class="text-right"><?= "R$ " . number_format($item['valor'], 2, ',', '.') ?></td>
                    <td>
                        <a href="/Programacao-Web-PHP/avaliacao/produtos/ver?id=<?= $item['id'] ?>" class="btn-action btn-ver">Ver</a>
                        <form action="/Programacao-Web-PHP/avaliacao/produtos/criar" method="GET" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>"/>
                            <button type="submit" class="btn-action btn-editar">Editar</button>
                        </form>
                        <form action="/Programacao-Web-PHP/avaliacao/api/produtos/deletar" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>"/>
                            <button type="submit" class="btn-action btn-excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>