<?php
$somma = 0;
$risultato = 0;
//Ciclo che esamina tutti i campi ricevuti
foreach($_POST as $key => $value)
{
    echo "Il campo POST: [".$key."] contiene il valore: ".$value."<br>";
}
?>
