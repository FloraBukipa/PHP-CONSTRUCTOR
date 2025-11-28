<?php
class Bicycle {
    public $type;
    public $color;

    public function __construct($type, $color) {
        $this->type = $type;
        $this->color = $color;
        echo "Bicycle details set: {$this->type} in {$this->color}\n";
    }
    public function getDetails() {
        return "Type: {$this->type}, Color: {$this->color}";
    }
}


// Example of class consumption
$bicycle = new Bicycle('Mountain', 'Red');
echo $bicycle->getDetails();

?>