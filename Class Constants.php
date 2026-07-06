# example ==================== Access Class Constants ==============================

<?php
class Goodbye {
  const MESSAGE = "Thank you for visiting W3Schools.com!";
}

echo Goodbye::MESSAGE; // Access constant
?>

# ==================== example ==============================

<?php
class Goodbye {
  const MESSAGE = "Thank you for visiting W3Schools.com!";

  public function bye() {
    echo self::MESSAGE; // Access constant
  }
}

$goodbye = new Goodbye();
$goodbye->bye();
?>