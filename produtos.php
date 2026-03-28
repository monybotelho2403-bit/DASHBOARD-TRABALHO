<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="dash.css">
<link rel="stylesheet" href="style.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css  ">
</head>

<body>

<div class="dashboard-container">

<?php include("menu.php"); ?>

<main>
                <div class="header-content">
                    <div class="header-title">
                        <h2>Produtos de Usuários</h2>
                        <p>Visualize e gerencie os produtos do usuário no sistema.</p>
                </div>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Titulo</th>
                            <th>Conteudo</th>
                            <th>Categoria</th>
                            <th>Status</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>01</td>
                                <td>Titulo</td>
                                <td>Conteudo do usuário</td>
                                <td>Categoria do usuário</td>
                                <td><span class="badge ativo">Ativo</span></td>
                            </tr>
                            <tr>
                                <td>02</td>
                                <td>Titulo</td>
                                <td>Conteudo do usuário</td>
                                <td>Categoria do usuário</td>
                                <td><span class="badge ativo">Ativo</span></td>
                            </tr>
                            <tr>
                                <td>03</td>
                                <td>Titulo</td>
                                <td>Conteudo do usuário</td>
                                <td>Categoria do usuário</td>
                                <td><span class ="badge inativo">Inativo</span></td>
                            </tr>
                        </tbody>
                        <tfoot>
                            <tr>
                                <td colspan="6" align="right">Informação da quantidade de registros...</td>
                            </td>
                            </tr>
                        </tfoot>
                </table>
            </div>
        </main>

</div>

<?php include 'rodape.php' ?>
</body>
</html>