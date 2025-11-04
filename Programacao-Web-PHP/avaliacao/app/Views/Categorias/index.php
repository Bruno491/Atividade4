<head>
    <link rel="stylesheet" href="/Programacao-Web-PHP/avaliacao/assets/css/crud.css"> 
</head>
<?php
$title = 'Categorias'; 
?>

<div class="crud-container">
    <h1><?= $title ?></h1>
    <form action="/Programacao-Web-PHP/avaliacao/categorias/criar" class="btn-create-container">  
        <button type="submit">Adicionar Categoria</button>
    </form>
    <form action="/Programacao-Web-PHP/avaliacao/categorias" method="GET" class="search-form">
        <input 
            type="text" 
            name="busca" 
            placeholder="Buscar por nome..." 
            value="<?= isset($busca) ? htmlspecialchars($busca) : '' ?>"
        >
        
        <button type="submit" class="btn-action btn-ver">Buscar</button> 
    </form>
    <table>
        <thead>
            <tr>
                <th class="text-center" style="width: 60px;">ID</th> 
                <th>Nome</th>
                <th style="width: 210px;">Ações</th> 
            </tr>
        </thead>
        <tbody>
            <?php foreach($categorias as $item): ?>
                <tr>
                    <td class="text-center"><?= $item['id'] ?></td>
                    <td><?= $item['nome'] ?></td>
                    
                    <td>
                        <a href="/Programacao-Web-PHP/avaliacao/categorias/ver?id=<?= $item['id'] ?>" class="btn-action btn-ver">Ver</a>
                        
                        <form action="/Programacao-Web-PHP/avaliacao/categorias/criar" method="GET" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>"/>
                            <button type="submit" class="btn-action btn-editar">Editar</button>
                        </form>

                        <form action="/Programacao-Web-PHP/avaliacao/api/categorias/deletar" method="POST" style="display:inline;">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>"/>
                            <button type="submit" class="btn-action btn-excluir">Excluir</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>