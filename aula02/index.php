<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Aula 02 - PHP + HTML</h1>
    <?php
         $nome = "Anderson";
        echo"<p style = \"color:red\"; >Bem vindo...$nome</p>";

        echo "<ul>";
        for ($i=1; $i <= 5 ; $i++) { 
             echo "<li> $i </li>";
        } 
        echo"</ul>";
?>





</body>
</html>