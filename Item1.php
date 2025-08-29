<?php
class Rectangle {
    private $width;
    private $height;

    public function __construct($width = 1, $height = 1) {
        $this->width = $width;
        $this->height = $height;
    }

    public function getArea() {
        return $this->width * $this->height;
    }

    public function getPerimeter() {
        return 2 * ($this->width + $this->height);
    }
}

// Example usage
$rect = new Rectangle(5, 10);
echo "Area: " . $rect->getArea() . PHP_EOL;
echo "Perimeter: " . $rect->getPerimeter() . PHP_EOL;
?>
