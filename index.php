<?php
require_once __DIR__ . '/vendor/autoload.php';

use Controllers\Mahasiswa;

$controller = new Mahasiswa();

if (!isset($_GET['act'])) {
    $controller->index();
} else {
    switch ($_GET['act']) {
        case 'home':
            $controller->index();
            break;
        case 'simpan':
            $controller->save();
            break;
        case 'tampil-data':
            $controller->show_data();
            break;
        case 'edit':
            $controller->edit();
            break;
        case 'update':
            $controller->update();
            break;
        case 'delete':
            $controller->delete();
            break;
        default:
            $controller->index();
            break;
    }
}
?>
