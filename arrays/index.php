<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    // INDEX ARRAys
    $cars = [ 
        "Toyota Corolla", "Honda Civic", "Ford Mustang", "Tesla Model Y", 
        "Chevrolet Silverado", "BMW 3 Series", "Mercedes-Benz C-Class", 
        "Audi A4", "Toyota RAV4", "Honda CR-V", "Volkswagen Golf", 
        "Porsche 911", "Hyundai Tucson", "Subaru Outback", "Jeep Wrangler", 
        "Nissan Altima", "Kia Sportage", "Mazda CX-5", "Ford F-150", "Lexus RX" 
    ];
    $total = count($cars);
    
    // Associative arrays
    $Student=[
        "age"=>20,
        "name"=>"mai",
        "gender"=>'M'
    ];
    echo "My name is $Student[name], i'm $Student[age] <br/>";

    echo "These are my favorite cars: $cars[11], $cars[3] and $cars[1] <br/> this is a dog"; 
    
    //Multidimentional array
    $Info = [
        ["mai", 20, 'M', "Camer", ["yaounde", "nkoabang", "lada"]],
        ["gracia", 19, 'F', "Camer"],
        ["Supriya", 18, 'F', "Indoa"]
    ];

    echo "<hr><br> testing multidimentional arrays...";
    // lada
    echo "<br>".$Info[0][4][2];

    //MULTIDIMENTIONAL Associative
    $Info2 = [
        [
            "age"=>20,
            "name"=>"mai",
            "gender"=>'M'
        ],
        [
            "age"=>25,
            "name"=>"mekue",
            "gender"=>'F'
        ],
        [
            "age"=>30,
            "name"=>"supriya",
            "gender"=>'F'
        ]
    ];

    echo "<hr><br> testing multidementional arrays <br>";
    echo $Info2[0]["name"]."<hr>";

    // To print the whole array
    echo print_r($Info2);
?> 

</body>
</html>