<?php
require_once '../../app/Classes/FileHandler.php';
require_once '../../app/Classes/VehicleActions.php';
require_once '../../app/Classes/VehicleBase.php';
require_once '../../app/Classes/VehicleManager.php';

use App\Classes\VehicleManager;

// Initialize manager
$manager = new VehicleManager('../../data/vehicles.json');

// Get vehicle ID from URL
$id = $_GET['id'] ?? '';

// Delete vehicle if ID exists
if ($id) {
    $manager->deleteVehicle($id);
}

// Redirect to index after deletion
header("Location: ../index.php");
exit;
?>
