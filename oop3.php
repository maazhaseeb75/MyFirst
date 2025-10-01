 <?php
class Fruit {
  public $name;
  public $color;
  public function __construct($name, $color) {
    $this->name = $name;
    $this->color = $color;
  }
  public function intro() {
    echo "The fruit is {$this->name} and the color is {$this->color}.";
  }

function __destruct() {
    echo "The fruit is {$this->name}. has been destruct";
  }
}

// Strawberry is inherited from Fruit
class Strawberry extends Fruit {
public $price;
public function __construct($name,$color,$price){
parent::__construct($name, $color); 
    $this->price=$price;
 
  }
public function getPrice() {
    echo " I am {$this->price}. ";
  }
  public function message() {
    echo "Am I a fruit or a berry? ";
  }
public function __toString()
    {
        return "This is Strawberry Object";
    }
}
$strawberry = new Strawberry("Strawberry", "red",3.00);
$strawberry->message();
$strawberry->intro();
$strawberry->getPrice();
echo "</br>";
echo $strawberry;
?> 