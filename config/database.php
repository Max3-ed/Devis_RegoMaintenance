# REGO Devis System

Application web de génération de devis techniques pour REGOMAINTENANCE.

## Structure du projet

- pp/ - Code source de l'application
- public/ - Fichiers accessibles publiquement
- config/ - Fichiers de configuration
- endor/ - Dépendances Composer

## Installation

1. Cloner le repository
2. Exécuter composer install
3. Configurer la base de données dans config/database.php
4. Accéder à public/index.php
"@ | Out-File -FilePath "README.md" -Encoding UTF8

# Créer les fichiers de configuration
@"
<?php
// Configuration de la base de données
return [
    'host' => 'localhost',
    'dbname' => 'rego_devis',
    'username' => 'root',
    'password' => '',
    'charset' => 'utf8mb4'
];
?>
