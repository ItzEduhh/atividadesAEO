<?php
$var = "5carros";

$teste = ($var + 10);

echo "$teste";

//Em teoria, o PHP converteria a string para ler apenas o número que aparece na frente do texto. somando assim, 
//e mostrando o resultado de "15". Pelo teste no PHP code runner, deu errado, provavelmente porque a versão pode estar
//acima do 8, o que pode deixar de converter as strings automáticamente.