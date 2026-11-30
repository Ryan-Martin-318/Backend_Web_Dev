<?php

$ch = curl_init();           // 1. create a curl handle - creates the request

// 1st: $ch is the request you're configuring.
// 2nd: the constant (CURLOPT_URL, CURLOPT_RETURNTRANSFER) picks which setting you're changing.
// 3rd: the value is what you're setting it to: a URL string for CURLOPT_URL, true or false for CURLOPT_RETURNTRANSFER.
curl_setopt($ch, CURLOPT_URL, "https://dog.ceo/api/breeds/image/random");  // setups the get request url
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);  // 2. return result as a string instead of printing

$response = curl_exec($ch);  // 3. run/sends the request
print_r($response); //json 

$ch = null;                  // 4. close the curl handle

$data = json_decode($response, true); //associative array
print_r($data); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <img src="<?= $data['message'] ?>" alt="">
</body>
</html>
