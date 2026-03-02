<?php
require_once '../../SRC/fonctionsConnexion.php';
require_once '../../SRC/fonctionsBDD.php';

$conn = connexionBDD('../../../DATA/DATABASE/CONFIG/config.php');

try {
    // Créer quelques clients de test
    $clientId1 = enregistreClient('Dupont', 'Jean', 'jean.dupont@email.com', '0123456789', 'password123', '123 Rue de la Paix, Paris', $conn);
    $clientId2 = enregistreClient('Martin', 'Marie', 'marie.martin@email.com', '0987654321', 'password456', '456 Avenue des Champs, Lyon', $conn);
    
    echo "<h2>Clients créés :</h2>";
    echo "<p>Client 1 ID: $clientId1</p>";
    echo "<p>Client 2 ID: $clientId2</p>";
    
    // Créer quelques colis de test
    $trackingNum1 = strtoupper(substr(uniqid('TR', true), 0, 12));
    $trackingNum2 = strtoupper(substr(uniqid('TR', true), 0, 12));
    $sqlPackage = "INSERT INTO packages (recipient_client_id, current_status_id, tracking_number, onpackage_sender_name, onpackage_sender_address, onpackage_recipient_name, onpackage_destination_address) VALUES (?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sqlPackage);
    
    $stmt->execute([$clientId1, 1, $trackingNum1, 'Expéditeur Test', '123 Rue de la Paix, Paris', 'Jean Dupont', '123 Rue de la Paix, Paris']);
    $stmt->execute([$clientId2, 1, $trackingNum2, 'Expéditeur Test', '456 Avenue des Champs, Lyon', 'Marie Martin', '456 Avenue des Champs, Lyon']);
    
    echo "<h2>Colis créés avec succès !</h2>";
    echo '<a href="index.php">Retour à la liste</a>';
    
} catch (Exception $e) {
    echo "<h2>Erreur : " . $e->getMessage() . "</h2>";
}

deconnexionBDD($conn);
?>