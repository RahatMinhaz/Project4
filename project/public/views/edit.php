<?php
include '/Projects/PHP/Project4/project/public/views/header.php';
require_once '../../app/Classes/FileHandler.php';
require_once '../../app/Classes/VehicleActions.php';
require_once '../../app/Classes/VehicleBase.php';
require_once '../../app/Classes/VehicleManager.php';

use App\Classes\VehicleManager;

$manager = new VehicleManager('../../data/vehicles.json');
$id = $_GET['id'] ?? '';
$vehicles = $manager->getVehicles();
$vehicle = null;

// Find the vehicle to edit
foreach ($vehicles as $v) {
    if ($v['id'] === $id) {
        $vehicle = $v;
        break;
    }
}

// Redirect if vehicle not found
if (!$vehicle) {
    header("Location: ../index.php");
    exit;
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'name'  => htmlspecialchars($_POST['name']),
        'type'  => htmlspecialchars($_POST['type']),
        'price' => htmlspecialchars($_POST['price']),
        'image' => htmlspecialchars($_POST['image'])
    ];
    $manager->editVehicle($id, $data);
    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Edit Vehicle</h2>

<form method="post">
    <div class="mb-3">
        <label class="form-label">Name</label>
        <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($vehicle['name']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Type</label>
        <input type="text" name="type" class="form-control" value="<?= htmlspecialchars($vehicle['type']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" value="<?= htmlspecialchars($vehicle['price']) ?>" required>
    </div>
    <div class="mb-3">
        <label class="form-label">Image URL / Filename</label>
        <input type="text" name="image" class="form-control" value="<?= htmlspecialchars($vehicle['image']) ?>" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Vehicle</button>
    <a href="../index.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
