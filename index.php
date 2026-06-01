<?php
require_once 'config/database.php';
require_once 'models/Acta.php';
require_once 'controllers/ActaController.php';

$controller = new ActaController();
$controller->index();
?>