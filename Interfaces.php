# Example ==================== Interfaces ==============================

<?php
// Define the interface
interface Animal {
  public function makeSound();
}

// Implement the interface in a class
class Cat implements Animal {
  public function makeSound() {
    echo "Meow";
  }
}

// Implement the interface in another class
class Dog implements Animal {
  public function makeSound() {
    echo "Woff";
  }
}

$cat = new Cat();
$cat->makeSound();

$dog = new Dog();
$dog->makeSound();
?>

# ==================== Using Interfaces ==============================

<?php
interface Animal {
  public function fromFamily();
  public function makeSound();
}

class Cat implements Animal {
  public function fromFamily() {
    echo "From family: Felidae (Relatives: lions, tigers, jaguars, lynx, cougars, and cheetahs).<br>";
  }
  public function makeSound() {
    echo "Sound: Meow.";
  }
}

class Dog implements Animal {
  public function fromFamily() {
    echo "From family: Canidae (Relatives: wolves, foxes, coyotes, jackals, and domestic dogs).<br>";
  }
  public function makeSound() {
    echo "Sound: Woff.";
  }
}

echo "<h3>Cats</h3>";
$cat = new Cat();
$cat->fromFamily();
$cat->makeSound();

echo "<h3>Dogs</h3>";
$dog = new Dog();
$dog->fromFamily();
$dog->makeSound();
?>