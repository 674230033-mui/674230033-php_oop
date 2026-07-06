# Example ===================== Public Access Modifier ==============================

<?php
class Fruit {
  public $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Can be accessed directly
$apple->get_details();
?>

# Example ===================== Private Access Modifier ==============================

<?php
class Fruit {
  private $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Error: Cannot access private property
$apple->get_details();
?>

# Example ===================== Protected Access Modifier ==============================

<?php
class Fruit {
  protected $name;

  public function get_details() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Fruit();
$apple->name = "Apple"; // Error: Cannot access protected property
$apple->get_details();
?>

# ===================== example ==============================

<?php
class Fruit {
  protected $name;

  public function setType($name) {
    $this->name = $name;
  }
}

class Apple extends Fruit {
  public function getType() {
    echo "Name: " . $this->name . ".";
  }
}

$apple = new Apple();
$apple->setType("Apple");
//echo $apple->name; // Error: Cannot access protected property
echo $apple->getType(); // Output: Name: Apple.
?>