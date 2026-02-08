<?php
/**
 * Index principal
 * Point d'entrée de l'application REGO Devis
 */

require_once __DIR__ . '/../app/Core/Router.php';
require_once __DIR__ . '/../config/routes.php';

// Démarrer l'application
\ = new Router();
\->dispatch();
?>
