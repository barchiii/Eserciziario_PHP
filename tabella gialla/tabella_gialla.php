<style>
    .giallo{
        background-color: yellow;
    }
    .verde{
        background-color: green;
    }

</style>
<?php
function disegna_tabella($righe,$colonne){
    echo "<TABLE width=30% border=1>";
    for($i=0;$i<$righe;$i++){
        echo "<TR>";
        for($j=0;$j<$colonne;$j++){
            if($j%2==0)
                if($i%2==0)
                    echo "<TD class='giallo'>&nbsp;</TD>";
                else
                    echo "<TD class='verde'>&nbsp;</TD>";
            else
                if($i%2==0)
                    echo "<TD class='verde'>&nbsp;</TD>";
                else
                    echo "<TD class='giallo'>&nbsp;</TD>";
        }
        echo "</TR>";
    }
    echo "</TABLE>";
}
disegna_tabella(20,20);
?>
