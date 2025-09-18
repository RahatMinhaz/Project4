<?php
namespace App\Classes;

class VehicleManager extends VehicleBase implements VehicleActions {
    use FileHandler;

    public function __construct($file) {
        $this->file = $file;
    }

    public function addVehicle($data) {
        $vehicles = $this->readFile();
        $data['id'] = uniqid();
        $vehicles[] = $data;
        $this->writeFile($vehicles);
    }

    public function editVehicle($id, $data) {
        $vehicles = $this->readFile();
        foreach ($vehicles as &$v) {
            if ($v['id'] === $id) {
                $v = array_merge($v, $data);
                break;
            }
        }
        $this->writeFile($vehicles);
    }

    public function deleteVehicle($id) {
        $vehicles = $this->readFile();
        $vehicles = array_filter($vehicles, fn($v) => $v['id'] !== $id);
        $this->writeFile(array_values($vehicles));
    }

    public function getVehicles() {
        return $this->readFile();
    }

    public function getDetails() {
        return [
            'name' => $this->name,
            'type' => $this->type,
            'price' => $this->price,
            'image' => $this->image
        ];
    }
}
?>
