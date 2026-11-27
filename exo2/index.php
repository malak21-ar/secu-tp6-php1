<?php
  $serveurs = [  //declarations
    "api-01"   => ["cpu" => 45, "ram" => 60, "status" => "1"],
    "api-02"   => ["cpu" => 92, "ram" => 78, "status" => "1"],
    "db-prod"  => ["cpu" => 70, "ram" => 95, "status" => "1"],
    "web-01"   => ["cpu" => 30, "ram" => 40, "status" => "1"],
    "web-02"   => ["cpu" => 55, "ram" => 65, "status" => "0"],
    "cache-01" => ["cpu" => 88, "ram" => 92, "status" => "1"]
];
// Variables pour le résumé
$totalOnline = 0;
$sommeScores = 0;
$meilleurScore = -1;
$meilleurNom = "";
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Exo2</title>
</head>
<body>
    <table  id="table1" border="1">
       <tr>
            <th>Serveur</th><th>CPU%</th><th>RAM%</th><th>Status</th><th>Score</th><th>État</th>
        </tr>
        <?php
        // Boucle sur chaque serveur (slide )
        foreach ($serveurs as $nom => $info) {
            $cpu = $info["cpu"];
            $ram = $info["ram"];

            // Score = 100 - (cpu+ram)/2
            $score = 100 - ($cpu + $ram) / 2;

            // Critique si cpu > 85 OU ram > 90 
            $critique = ($cpu > 85 || $ram > 90);

            $statusTexte = ($info["status"] == "1") ? "online" : "offline";

            // État 
            if ($critique) {
                $etat = "CRITIQUE";
            } elseif ($score >= 50) {
                $etat = "OK";
            } else {
                $etat = "ATTENTION";
            }

            if ($statusTexte == "offline") {
                $couleur = "rgb(200,200,200)";
            } elseif ($critique) {
                $couleur = "rgb(255,180,180)";
            } elseif ($score >= 50) {
                $couleur = "rgb(180,255,180)";
            } else {
                $couleur = "rgb(255,220,150)";
            }

            if ($statusTexte == "online") { $totalOnline++; }
            $sommeScores += $score;
            if ($score > $meilleurScore) {
                $meilleurScore = $score;
                $meilleurNom = $nom;
            }

            echo '<tr class="row" style="background-color:' . $couleur . '">';
            echo '<td class="serveur">' . $nom . '</td>';
            echo '<td class="cpu">' . $cpu . '</td>';
            echo '<td class="ram">' . $ram . '</td>';
            echo '<td class="status">' . $statusTexte . '</td>';
            echo '<td class="score">' . $score . '</td>';
            echo '<td class="etat">' . $etat . '</td>';
            echo '</tr>';
        }

        $moyenne = $sommeScores / count($serveurs);
        ?>
    </table>

    <h1>Résumé</h1>
    <p>Serveurs online: <span id="total_online_servers"><?php echo $totalOnline; ?></span></p>
    <p>Score moyen: <span id="moy_scores"><?php echo $moyenne; ?></span></p>
    <p>Meilleur serveur: <span id="best_serv"><?php echo $meilleurNom . " (" . $meilleurScore . ")"; ?></span></p>

</body>
</html>