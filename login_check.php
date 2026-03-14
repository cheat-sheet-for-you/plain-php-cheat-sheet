<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testproject";

try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
  die("Could not connect. " . $e->getMessage());
}

try {
  $sql = "SELECT id, email, password FROM users";
  // Execute the SQL query
  $result = $conn->query($sql);
  // Process the result set
  if ($result->rowCount() > 0) {
   
    // Output data of each row
    while($row = $result->fetch()) {
     if($row['email'] === $_POST['email']){
            echo "email doğru";
     }
    }

    unset($result);
}else {
    echo "No records found.";
  }
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}

$conn = null;


/*




session_start();

if($_POST['password'] ==="ali" && $_POST['email'] ==="ali@gmail.com" ){
    echo "giriş başarılı";
    $_SESSION['password'] =$_POST['password'];
    $_SESSION['email'] =$_POST['email'];

}else{
    echo "giriş başarısız";
}
print_r($_SESSION);

*/
?>