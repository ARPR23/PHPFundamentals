<?php
/**
 * Car Dealership Inventory System — AAU5
 *
 * Models a dealership's vehicles using inheritance: Vehicle is the base
 * class holding shared properties and behavior, Car/Truck/Motorcycle
 * extend it with their own unique attribute. Includes a form for adding
 * new vehicles and a static counter tracking how many have been created.
 */

// Hardcoded examples just to prove the inheritance actually works before I trust the form to build objects for me
$car = new Car("Toyota", "Camry", 2022, 25000, 4);
$truck = new Truck("Ford", "F-150", 2021, 35000, 2000);
$motorcycle = new Motorcycle("Harley-Davidson", "Street 750", 2020, 7500, "Cruiser");

// Three different classes, same method call — each one runs its own version of displayInfo(), not Vehicle's
$car->displayInfo();
$truck->displayInfo();
$motorcycle->displayInfo();

echo "Total Vehicles Created: " . Vehicle::$vehicleCount . "<br><br>"; // Vehicle:: because it's static, not tied to $car, $truck, or $motorcycle specifically

// compareTo() only exists on Vehicle, but it happily compares a Car to a Truck and a Truck to a Motorcycle
echo $car->compareTo($truck) . "<br>";
echo "Price Difference: $" . number_format(abs($car->price - $truck->price), 2) . "<br><br>"; // abs() so it reads the same regardless of which one's pricier

echo $truck->compareTo($motorcycle) . "<br>";
echo "Price Difference: $" . number_format(abs($truck->price - $motorcycle->price), 2) . "<br><br>";
?>

<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>AAU5</title>
  </head>
  <body>

<?php
// Base class — everything a Car, Truck, or Motorcycle has in common lives here so I only write it once
class Vehicle {
  public $brand;
  public $model;
  public $year;
  public $price;

  public static $vehicleCount = 0; //Static variable to keep track of the number of vehicles created.

  public function __construct($brand, $model, $year, $price) { //Using the constructor method we save time by automatically creating an object using the New method.
    $this->brand = $brand;
    $this->model = $model;
    $this->year = $year;
    $this->price = $price;

    self::$vehicleCount++; // self:: because this belongs to the class, not to just this one object — every subclass shares the same counter
  }

  // Every subclass overrides this — they call parent::displayInfo() first, then tack on their own line
  public function displayInfo() {
    echo "Brand: " . $this->brand . "<br>";
    echo "Model: " . $this->model . "<br>";
    echo "Year: " . $this->year . "<br>";
    echo "Price: $" . number_format($this->price, 2) . "<br><br>";
  }

  // Takes any Vehicle, not just another Vehicle specifically — so I can compare a Car straight against a Truck
  public function compareTo(Vehicle $other) {
    if ($this->price > $other->price) {
      return "{$this->model} is more expensive than {$other->model}"; // This vehicle is more expensive
    } elseif ($this->price < $other->price) {
      return "{$this->model} is less expensive than {$other->model}"; // This vehicle is less expensive
    } else {
      return "{$this->model} and {$other->model} have the same price"; // Both vehicles have the same price
    }
  }
}

// extends Vehicle — gets brand/model/year/price/displayInfo()/compareTo() for free, I only add what's actually different about a car
class Car extends Vehicle {
  public $numDoors;

  public function __construct($brand, $model, $year, $price, $numDoors) {
    parent::__construct($brand, $model, $year, $price); // Call the parent constructor to initialize common properties
    $this->numDoors = $numDoors;
  }

  public function displayInfo() {
    parent::displayInfo(); // Call the parent method to display common properties, then just add the door count below
    echo "Number of Doors: " . $this->numDoors . "<br>";
  }
}

// Same idea as Car — the only thing worth adding for a truck is how much it can haul
class Truck extends Vehicle {
  public $payloadCapacity;

  public function __construct($brand, $model, $year, $price, $payloadCapacity) {
    parent::__construct($brand, $model, $year, $price); // Call the parent constructor to initialize common properties
    $this->payloadCapacity = $payloadCapacity;
  }

  public function displayInfo() {
    parent::displayInfo(); // shared info first, then the payload line
    echo "Payload Capacity: " . $this->payloadCapacity . " lbs<br>";
  }
}

// Motorcycles don't have doors or payload, they've got a handlebar type instead — that's the whole reason this needs its own class
class Motorcycle extends Vehicle {
  public $handlebarType;

  public function __construct($brand, $model, $year, $price, $handlebarType) {
    parent::__construct($brand, $model, $year, $price); // Call the parent constructor to initialize common properties
    $this->handlebarType = $handlebarType;
  }

  public function displayInfo() {
    parent::displayInfo(); // same pattern — shared info, then the handlebar line
    echo "Handlebar Type: " . $this->handlebarType . "<br>";
  }
}
?>

<!-- posts back to this same file — PHP_SELF means the submission handler down below lives right here instead of a separate page -->
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>">
  <label>Vehicle Type:
    <!-- onchange runs showUniqueField() below every time this dropdown changes, before the form is even submitted -->
    <select name="vehicleType" id="vehicleType" onchange="showUniqueField()">
      <option value="car">Car</option>
      <option value="truck">Truck</option>
      <option value="motorcycle">Motorcycle</option>
    </select>
  </label><br>
  <label>Brand: <input type="text" name="brand" required></label><br>
  <label>Model: <input type="text" name="model" required></label><br>
  <label>Year: <input type="number" name="year" required></label><br>
  <label>Price: <input type="number" step="0.01" name="price" required></label><br>

  <!-- all three of these sit in the page at the same time — the JS just hides two of them depending on the dropdown -->
  <div id="carFields">
    <label>Number of Doors: <input type="number" name="numDoors"></label>
  </div>
  <div id="truckFields" style="display:none;">
    <label>Payload Capacity (lbs): <input type="number" name="payloadCapacity"></label>
  </div>
  <div id="motorcycleFields" style="display:none;">
    <label>Handlebar Type: <input type="text" name="handlebarType"></label>
  </div>
  <button type="submit">Add Vehicle</button>
</form>
<script>
  // reads whatever's currently picked, shows the matching div, hides the other two — all client-side, no reload needed
  function showUniqueField() {
    const type = document.getElementById("vehicleType").value;
    document.getElementById("carFields").style.display = type === "car" ? "block" : "none";
    document.getElementById("truckFields").style.display = type === "truck" ? "block" : "none";
    document.getElementById("motorcycleFields").style.display = type === "motorcycle" ? "block" : "none";
  }
</script>
<?php
// only runs after the form is actually submitted — otherwise $_POST is empty and this would throw errors on the first page load
    if ($_SERVER["REQUEST_METHOD"] === "POST") {
      $type  = $_POST["vehicleType"];
      $brand = $_POST["brand"];
      $model = $_POST["model"];
      $year  = $_POST["year"];
      $price = $_POST["price"];

  // basically doing by hand what a Factory pattern would do for me — pick the class based on a value I don't know until runtime
  switch ($type) {
    case "car":
      $newVehicle = new Car($brand, $model, $year, $price, $_POST["numDoors"]);
      break;
    case "truck":
      $newVehicle = new Truck($brand, $model, $year, $price, $_POST["payloadCapacity"]);
      break;
    case "motorcycle":
      $newVehicle = new Motorcycle($brand, $model, $year, $price, $_POST["handlebarType"]);
      break;
  }

  echo "<h3>New Vehicle Added:</h3>";
  $newVehicle->displayInfo(); // don't need an if/else here — whatever class $newVehicle ended up being, it runs its own displayInfo()
  echo "Total Vehicles Created: " . Vehicle::$vehicleCount . "<br>";
}
?>
  </body>
</html>