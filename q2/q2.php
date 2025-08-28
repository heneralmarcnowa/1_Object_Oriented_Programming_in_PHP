<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;
    
    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }
    
    // Getter methods for a, b, and c
    public function getA() {
        return $this->a;
    }
    
    public function getB() {
        return $this->b;
    }
    
    public function getC() {
        return $this->c;
    }
    
    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }
    
    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
    }
    
    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
    }
}

// Test the class

echo "Question 2: QuadraticEquation Class\n\n";

// Test case 1: ax² + bx + c = 0 where a=1, b=-3, c=2
$equation1 = new QuadraticEquation(1, -3, 2);
echo "Equation: " . $equation1->getA() . "x² + (" . $equation1->getB() . ")x + " . $equation1->getC() . " = 0\n";
echo "a = " . $equation1->getA() . ", b = " . $equation1->getB() . ", c = " . $equation1->getC() . "\n";
echo "Discriminant: " . $equation1->getDiscriminant() . "\n";
echo "Root 1: " . $equation1->getRoot1() . "\n";
echo "Root 2: " . $equation1->getRoot2() . "\n\n";
