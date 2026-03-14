<?php

header("Content-Type: application/json");

// DATABASE CONNECTION
$host = "localhost";
$db = "testproject";
$user = "root";
$pass = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8",$user,$pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e){
    echo json_encode(["error"=>$e->getMessage()]);
    exit;
}

// REQUEST METHOD
$method = $_SERVER['REQUEST_METHOD'];

// GET ID PARAMETER
$id = isset($_GET['id']) ? $_GET['id'] : null;


// GET (READ)
if($method == "GET"){

    if($id){

        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        echo json_encode($user);

    }else{

        $stmt = $pdo->query("SELECT * FROM users");
        $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

        echo json_encode($users);
    }

}



// POST (CREATE)
elseif($method == "POST"){

    $data = json_decode(file_get_contents("php://input"),true);

    $stmt = $pdo->prepare("INSERT INTO users(name,email) VALUES(?,?)");

    $stmt->execute([
        $data['name'],
        $data['email']
    ]);

    echo json_encode(["message"=>"User created"]);
}



// PUT (UPDATE)
elseif($method == "PUT"){

    $data = json_decode(file_get_contents("php://input"),true);

    $stmt = $pdo->prepare("UPDATE users SET name=?, email=? WHERE id=?");

    $stmt->execute([
        $data['name'],
        $data['email'],
        $id
    ]);

    echo json_encode(["message"=>"User updated"]);
}



// DELETE
elseif($method == "DELETE"){

    $stmt = $pdo->prepare("DELETE FROM users WHERE id=?");
    $stmt->execute([$id]);

    echo json_encode(["message"=>"User deleted"]);
}

?>