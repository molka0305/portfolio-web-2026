
<?php

// ==========================================
// RECUPERER LE PARCOURS UNIVERSITAIRE
// ==========================================

function getParcours(PDO $pdo): array
{
    $sql = "SELECT * FROM parcours
            ORDER BY annee_debut DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}


// ==========================================
// RECUPERER LES STAGES
// ==========================================

function getStages(PDO $pdo): array
{
    $sql = "SELECT * FROM stages
            ORDER BY date_debut DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}


// ==========================================
// RECUPERER LES CERTIFICATIONS
// ==========================================

function getCertifications(PDO $pdo): array
{
    $sql = "SELECT * FROM certifications
            ORDER BY date_obtention DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}


// ==========================================
// RECUPERER TOUS LES PROJETS
// OU FILTRER PAR TYPE
// ==========================================

function getProjets(PDO $pdo, ?string $type = null): array
{
    if ($type !== null) {

        $sql = "SELECT * FROM projets
                WHERE type = :type
                ORDER BY date_realisation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute(['type' => $type]);

    } else {

        $sql = "SELECT * FROM projets
                ORDER BY date_realisation DESC";

        $stmt = $pdo->prepare($sql);
        $stmt->execute();

    }

    return $stmt->fetchAll();
}


// ==========================================
// RECUPERER LES TROIS DERNIERS PROJETS
// ==========================================

function getDerniersProjets(PDO $pdo): array
{
    $sql = "SELECT * FROM projets
            ORDER BY date_realisation DESC
            LIMIT 3";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}
