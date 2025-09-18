<?php
include '/Projects/PHP/Project4/project/public/views/header.php';
require_once '../../app/Classes/FileHandler.php';
require_once '../../app/Classes/VehicleActions.php';
require_once '../../app/Classes/VehicleBase.php';
require_once '../../app/Classes/VehicleManager.php';

use App\Classes\VehicleManager;

$manager = new VehicleManager('../../data/vehicles.json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $type = htmlspecialchars($_POST['type']);
    $price = htmlspecialchars($_POST['price']);
    $image = htmlspecialchars($_POST['image']);

    if ($name && $type && $price && $image) {
        $manager->addVehicle(compact('name','type','price','image'));
        header("Location: ../index.php");
        exit;
    } else {
        $error = "All fields are required.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Vehicle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
<h2>Add Vehicle</h2>
<?php if(isset($error)) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="post">
    <div class="mb-3">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Type</label>
        <input type="text" name="type" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Price</label>
        <input type="number" name="price" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Image URL / Filename</label>
        <input type="text" name="image" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Add Vehicle</button>
    <a href="../index.php" class="btn btn-secondary">Cancel</a>
</form>
</body>
</html>
