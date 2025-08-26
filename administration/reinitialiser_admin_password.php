<?php
// Script de réinitialisation du mot de passe pour l'administrateur 'bargo'
$host = 'localhost';
$dbname = 'Bibliotheque_islamique';
$username = 'root';
$password = '70446100';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Vérifier si l'utilisateur existe
    $stmt = $pdo->prepare("SELECT id_admin FROM admins WHERE username = ?");
    $stmt->execute(['bargo']);
    $admin = $stmt->fetch();

    if ($admin) {
        // Réinitialiser le mot de passe
        $new_password = '0173752789';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $update_stmt = $pdo->prepare("UPDATE admins SET password = ?, tentatives_connexion = 0, bloque_jusqu = NULL, statut = 'actif' WHERE username = ?");
        $update_stmt->execute([$hashed_password, 'bargo']);

        echo "✅ Mot de passe réinitialisé avec succès pour l'utilisateur 'bargo'<br>";
        echo "🔑 Nouveau mot de passe : $new_password<br>";
        echo "🔓 Compte débloqué et activé<br>";
        echo "📊 Tentatives de connexion remises à zéro<br>";
    } else {
        // Créer l'utilisateur s'il n'existe pas
        echo "⚠️ Utilisateur 'bargo' non trouvé. Création du compte...<br>";

        $new_password = '0173752789';
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

        $insert_stmt = $pdo->prepare("INSERT INTO admins (username, password, nom_complet, email, telephone, role, statut, adresse_ip_creation, date_creation) VALUES (?, ?, ?, ?, ?, 'admin', 'actif', ?, NOW())");

        $insert_stmt->execute([
            'bargo',
            $hashed_password,
            'Administrateur Bargo', // Vous pouvez changer ce nom
            'bargo@example.com',    // Vous pouvez changer cet email
            '',                     // Téléphone (optionnel)
            $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1'
        ]);

        echo "✅ Compte administrateur 'bargo' créé avec succès !<br>";
        echo "🔑 Mot de passe : $new_password<br>";
        echo "📧 Email par défaut : bargo@example.com<br>";
        echo "👤 Nom complet : Administrateur Bargo<br>";
    }

    echo "<br>🎯 Vous pouvez maintenant vous connecter avec :<br>";
    echo "- Nom d'utilisateur : <strong>bargo</strong><br>";
    echo "- Mot de passe : <strong>0173752789</strong><br>";
} catch (PDOException $e) {
    echo "❌ Erreur : " . $e->getMessage();
}
