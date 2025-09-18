<?php
namespace App\Classes;

trait FileHandler {
    protected $file;

    public function readFile() {
        if (!file_exists($this->file)) {
            file_put_contents($this->file, json_encode([]));
        }
        $data = file_get_contents($this->file);
        return json_decode($data, true);
    }

    public function writeFile($data) {
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }
}
?>
