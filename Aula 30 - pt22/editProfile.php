<?php
session_start();
include_once('conect.php');

$sql = "SELECT * FROM usuarios WHERE ID = '$id'";
$result->query($sql);

$id = $_SESSION['id'];

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>Document</title>
</head>
<body>
    <?php
    include_once('header.php');
    ?>
    <div class="corpoP">
        <h1>Editar Perfil:</h1>

        <form action="back_editProfile.php" method="post" enctype="multipart/form-data">
            <small>Nome de Usuário</small><input name="nome" type="text" value="<?=  ?>">
            <small>Data de Nascimento</small><input name="date" type="date" value="<?=  ?>">
            <small>Email</small><input name="email" type="email" value="<?=  ?>">
            <small>Foto</small><input type="file" name="foto" accept="image/<?=  ?>">

            <button>- Editar -</button>
        </form>
    </div>


</body>
</html>