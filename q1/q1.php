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
    
    // Getter methods
    public function getWidth() {
        return $this->width;
    }
    
    public function getHeight() {
        return $this->height;
    }
}

// Test the Rectangle class
echo "Question 1: Rectangle Class\n\n";

// Test with default values
$rectangle1 = new Rectangle();
echo "Rectangle with default values - Width: " . $rectangle1->getWidth() . ", Height: " . $rectangle1->getHeight() . "\n";
echo "Area: " . $rectangle1->getArea() . "\n";
echo "Perimeter: " . $rectangle1->getPerimeter() . "\n\n";

// Test with specified values
$rectangle2 = new Rectangle(5, 10);
echo "Rectangle with specified values - Width: " . $rectangle2->getWidth() . ", Height: " . $rectangle2->getHeight() . "\n";
echo "Area: " . $rectangle2->getArea() . "\n";
echo "Perimeter: " . $rectangle2->getPerimeter() . "\n\n";

// Test with another set of values
$rectangle3 = new Rectangle(7, 3);
echo "Rectangle with specified values - Width: " . $rectangle3->getWidth() . ", Height: " . $rectangle3->getHeight() . "\n";
echo "Area: " . $rectangle3->getArea() . "\n";
echo "Perimeter: " . $rectangle3->getPerimeter() . "\n";
?>
