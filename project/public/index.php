<?php
include '/Projects/PHP/Project4/project/public/views/header.php';
require_once '../app/Classes/FileHandler.php';
require_once '../app/Classes/VehicleActions.php';
require_once '../app/Classes/VehicleBase.php';
require_once '../app/Classes/VehicleManager.php';

use App\Classes\VehicleManager;

$manager = new VehicleManager('../data/vehicles.json');
$vehicles = $manager->getVehicles();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Vehicle Listing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { margin-top: 30px; }
        .card-img-top { height: 180px; object-fit: cover; }
    </style>
    <script>
        function confirmDelete(url) {
            if (confirm("Are you sure you want to delete this vehicle?")) {
                window.location.href = url;
            }
        }
    </script>
</head>
<body class="container">
    <nav class="d-flex justify-content-between align-items-center mb-4">
        <h2>Vehicle Listing</h2>
        <!-- <a href="views/add.php" class="btn btn-success">Add Vehicle</a> -->
    </nav>

    <div class="row">
        <?php if (empty($vehicles)): ?>
            <p class="text-muted">No vehicles found. Add some vehicles!</p>
        <?php endif; ?>

        <?php foreach ($vehicles as $v): ?>
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="<?= htmlspecialchars($v['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($v['name']) ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= htmlspecialchars($v['name']) ?></h5>
                        <p class="card-text">Type: <?= htmlspecialchars($v['type']) ?></p>
                        <p class="card-text">Price: $<?= htmlspecialchars($v['price']) ?></p>
                        <div class="mt-auto d-flex justify-content-between">
                            <a href="views/edit.php?id=<?= $v['id'] ?>" class="btn btn-primary btn-sm">Edit</a>
                            <button onclick="confirmDelete('views/delete.php?id=<?= $v['id'] ?>')" class="btn btn-danger btn-sm">Delete</button>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
