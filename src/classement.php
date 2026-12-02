<?php
// Calcul du classement : 3 points pour une victoire, 1 pour un nul, 0 pour une defaite.
// Tri : points, puis difference de buts, puis nom de l'equipe.

class Classement
{
    public static function calculer(array $matchs): array
    {
        $equipes = [];

        foreach ($matchs as $m) {
            foreach ([$m['dom'], $m['ext']] as $nom) {
                if (!isset($equipes[$nom])) {
                    $equipes[$nom] = [
                        'nom' => $nom,
                        'j' => 0,
                        'pts' => 0,
                        'diff' => 0
                    ];
                }
            }

            $equipes[$m['dom']]['j']++;
            $equipes[$m['ext']]['j']++;

            $equipes[$m['dom']]['diff'] += $m['sd'] - $m['se'];
            $equipes[$m['ext']]['diff'] += $m['se'] - $m['sd'];

            if ($m['sd'] > $m['se']) {
                $equipes[$m['dom']]['pts'] += 3;
            } elseif ($m['sd'] < $m['se']) {
                $equipes[$m['ext']]['pts'] += 3;
            } else {
                $equipes[$m['dom']]['pts'] += 1;
                $equipes[$m['ext']]['pts'] += 1;
            }
        }

        $liste = array_values($equipes);

        usort($liste, function ($a, $b) {
            return [$b['pts'], $b['diff'], $a['nom']]
                <=> [$a['pts'], $a['diff'], $b['nom']];
        });

        return $liste;
    }
}