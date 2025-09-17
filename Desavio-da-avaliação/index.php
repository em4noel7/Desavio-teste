<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>desafio calculadora</title>
   <link rel="stylesheet" href="./style.css">
</head>
<body>
    <h1>Caucule aqui</h1>
    <form action="./processa.php" method="POST">

<label for="nome">Numero A:</label><br>
<input type="number" id="nome" name="number"><br>

<label for="idade">Numero B:</label><br>
<input type="number" id="idade" name="number"><br>

<select name="Escolha sua opração" id="Escolha sua opração">

<option value="">SELECIONE UMA OPÇÃO</option>
<option value="">+</option>
<option value="">-</option>
<option value="">*</option>
<option value="">/</option>

</select><br>

<button>=</button>
    </form>


    
</body>
</html>