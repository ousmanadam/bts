<?php
// app/Models/PointageModel.php

require_once ROOT_PATH . '/app/Core/Model.php';

class PointageModel extends Model {

    public function getToday($idStagiaire) {
        $stmt = $this->db->prepare(
            'SELECT * FROM Pointage WHERE id_stagiaire = ? AND date_pointage = CURRENT_DATE'
        );
        $stmt->execute([$idStagiaire]);
        return $stmt->fetch();
    }

    public function pointArrivee($idStagiaire) {
        $heureActuelle = date('H:i:s');
        
        // Sécurité : Refuser les pointages absurdes avant 05h00
        if ($heureActuelle < '05:00:00') {
            return false;
        }

        $statut = 'Présent';

        // Calcul du retard (15 minutes après l'heure d'entrée configurée)
        $heureEntree = HEURE_ENTREE_STAGIAIRE;
        $heureLimite = date('H:i:s', strtotime($heureEntree . ' +15 minutes'));

        if ($heureActuelle > $heureLimite) {
            $statut = 'En retard';
        }

        $stmt = $this->db->prepare(
            "INSERT INTO Pointage (date_pointage, heure_arrivee, statut_journalier, id_stagiaire)
             VALUES (CURRENT_DATE, ?, ?, ?)"
        );
        return $stmt->execute([$heureActuelle, $statut, $idStagiaire]);
    }

    public function pointDepart($idPointage) {
        $heure = date('H:i:s');
        // On ne change le statut en 'Présent' QUE SI il est actuellement 'En attente'
        // Si le stagiaire était 'En retard', le statut 'En retard' doit être conservé.
        $stmt = $this->db->prepare(
            "UPDATE Pointage 
             SET heure_depart = ?, 
                 statut_journalier = CASE 
                     WHEN statut_journalier = 'En attente' THEN 'Présent' 
                     ELSE statut_journalier 
                 END
             WHERE id_pointage = ?"
        );
        return $stmt->execute([$heure, $idPointage]);
    }

    public function getHistoriqueComplet($idStagiaire, $dateDebut, $dateFin = null) {
        // 1. Récupérer les pointages réels
        $stmt = $this->db->prepare(
            'SELECT *, TIMEDIFF(heure_depart, heure_arrivee) AS duree
             FROM Pointage WHERE id_stagiaire = ?
             ORDER BY date_pointage DESC'
        );
        $stmt->execute([$idStagiaire]);
        $pointages = $stmt->fetchAll();

        // Indexer les pointages par date pour un accès rapide
        $pointagesParDate = [];
        foreach ($pointages as $p) {
            $pointagesParDate[$p['date_pointage']] = $p;
        }

        // 2. Générer l'historique complet
        $historique = [];
        $today = date('Y-m-d');
        $start = new DateTime($dateDebut);
        $end = new DateTime(($dateFin && $dateFin < $today) ? $dateFin : $today);
        
        // On remonte au maximum 30 jours pour ne pas surcharger
        $trenteJoursAvant = new DateTime('-30 days');
        if ($start < $trenteJoursAvant) $start = $trenteJoursAvant;

        $interval = new DateInterval('P1D');
        $period = new DatePeriod($start, $interval, $end->modify('+1 day'));

        // On parcourt les dates (de la plus récente à la plus ancienne)
        $dates = iterator_to_array($period);
        $dates = array_reverse($dates);

        foreach ($dates as $dateObj) {
            $dateStr = $dateObj->format('Y-m-d');
            $dayOfWeek = $dateObj->format('N'); // 1 (Mon) to 7 (Sun)

            if (isset($pointagesParDate[$dateStr])) {
                // On a un pointage réel
                $historique[] = $pointagesParDate[$dateStr];
            } elseif ($dayOfWeek < 6) { 
                // C'est un jour ouvré (Lundi-Vendredi) sans pointage -> ABSENT
                $historique[] = [
                    'date_pointage' => $dateStr,
                    'heure_arrivee' => null,
                    'heure_depart' => null,
                    'statut_journalier' => 'Absent',
                    'duree' => null
                ];
            }
        }

        return $historique;
    }
}
