<?php
// Routes de l'application
return [
    '/' => 'DashboardController@index',
    '/devis' => 'DevisController@index',
    '/devis/create' => 'DevisController@create',
    '/catalogue' => 'CatalogueController@index'
];
?>
