<?php
require_once "Pessoa.php";

$pessoa1 = new Pessoa();
$pessoa1->nome = "João";
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <title>Apresentação</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="card">
        <?php echo $pessoa1->apresentar(); ?>
    </div>

</body>

</html>