<?php
require_once __DIR__ . '/../../config/session.php';
requireLogin();

require_once __DIR__ . '/../../controllers/StudentController.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $controller = new StudentController();
    $controller->delete($_POST['id']);
} else {
    header("Location: index.php");
    exit();
}
?>
