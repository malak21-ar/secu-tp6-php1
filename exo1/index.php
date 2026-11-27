<?php
$etudiantsNote = [ //declaration (slide 63/64 )
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
];

// Fonction qui vérifie si la note est >= 10 
function estAdmissible($note) {   //(slide 72)
    return $note >= 10;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exo1</title>
</head>
<body>
    <table id="table1" border="1">
        <tr><th>Etudiant</th><th>Note</th></tr>

        <?php
        foreach ($etudiantsNote as $nom => $note) {   //(slide 69/70/71)
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
            echo '<tr class="row">';    //echo slide 25
            echo '<td class="etud">' . $nom . '</td>';
            echo '<td class="note" style="background-color:' . $couleur . '">' . $note . '</td>';
            echo '</tr>';
        }
        ?>
    </table>
</body>
</html>