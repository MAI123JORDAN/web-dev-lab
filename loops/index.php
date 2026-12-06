<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        $cars = array("Toyota Corolla","Honda Civic","Ford Mustang","Tesla Model Y","BMW M3","Mercedes-Benz C-Class","Audi A4","Hyundai Tucson","Mazda3","Nissan Altima");

        //for loop
        // for ($i=0; $i <= count($cars); $i++) { 
        //     # code...
        //     echo "$cars[$i] <br>";
        // }

        // foreach
        foreach($cars as $car){
            echo $car . "<br>";
        }
    ?>
</body>
</html>