<?php

header('Content-Type: application/json');

$users =[
    ["name" =>"ali", "age" =>"25" ],
    ["name" =>"ahmet", "age" =>"20" ]
];

$users_json = json_encode($users);

if($_SERVER["REQUEST_METHOD"] ==="GET"){
    echo $users_json;
}
else if($_SERVER["REQUEST_METHOD"] === "POST"){
    echo    "this post reques";
}else{

   http_response_code(405);
   echo json_encode(["Method Not Allowed"]);

}


?>
