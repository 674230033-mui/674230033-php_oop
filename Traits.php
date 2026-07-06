# ============================== example ==============================

<?php
// Define a trait
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }
}

// Use the trait in a class
class Welcome {
  use message1;
}

$obj = new Welcome();
$obj->msg1();
?>

# example ============================== Two Classes and One Trait ==============================

<?php
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }
  public function msg2() {
    echo "Traits reduce code duplication! ";
  }
  public function msg3() {
    echo "Hello World!";
  }
}

class Welcome {
  use message1;
}

class Welcome2 {
  use message1;
}

$obj = new Welcome();
$obj->msg1();
echo "<br>";

$obj2 = new Welcome2();
$obj2->msg1();
$obj2->msg2();
$obj2->msg3();
?>

# example ============================== Using Multiple Traits ==============================

<?php
trait message1 {
  public function msg1() {
    echo "PHP OOP is fun! ";
  }
}

trait message2 {
  public function msg2() {
    echo "Traits reduce code duplication!";
  }
}

class Welcome {
  use message1;
}

class Welcome2 {
  use message1, message2;
}

$obj = new Welcome();
$obj->msg1();
echo "<br>";

$obj2 = new Welcome2();
$obj2->msg1();
$obj2->msg2();
?>
