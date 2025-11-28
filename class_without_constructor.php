<?php


class Bicycle {
    public $type;
    public $color;

    public function setDetails($type, $color) {
        $this->type = $type;
        $this->color = $color;
        echo "Bicycle details set: {$this->type} in {$this->color}\n";
    }
    public function getDetails() {
        return "Type: {$this->type}, Color: {$this->color}";
    }
}


// Example of class consumption
// Example of class usage
$bicycle = new Bicycle();
$bicycle->setDetails('Mountain', 'Red');
echo $bicycle->getDetails();
?>


