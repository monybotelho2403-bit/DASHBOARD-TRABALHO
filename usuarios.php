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
                        <h2>Gestão de Usuários</h2>
                        <p>Visualize e gerencie as permissões do usuário no sistema.</p>
                </div>

                <a href="cad-usuario.php" class="btn-add"><i class="fa-solid fa-plus"></i>Adiconar Usuário</a>
            </div>
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>E-mail</th>
                            <th>Acesso</th>
                            <th>Status</th>
                            <th>Ações</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>01</td>
                                <td>Eric Freitas</td>
                                <td>eric@unifev.edu.br</td>
                                <td>Administrador</td>
                                <td><span class="badge ativo">Ativo</span></td>
                                <td><button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
                            </tr>
                            <tr>
                                <td>02</td>
                                <td>Ana Souza</td>
                                <td>ana.souza@email.com</td>
                                <td>Editor</td>
                                <td><span class="badge ativo">Ativo</span></td>
                                <td><button class="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
                            </tr>
                            <tr>
                                <td>03</td>
                                <td>Carlos Lima</td>
                                <td>carlos.lima@servidor.com</td>
                                <td>Usuário</td>
                                <td><span class ="badge inativo">Inativo</span></td>
                                <td><button class ="btn-icon"><i class="fa-solid fa-pen-to-square"></i></button></td>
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