<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>These are my fruits in order: </h1>
    <?php
        // list of fruits
        $fruits = ["Orange", "Pinaple", "Banana", "Apple", "Avocado", "PawPaw", "Gauva", "Mango", "WaterMelon"];
    ?>
    <ol>
        <?php 
            foreach ($fruits as $fruit){
                echo "<li> $fruit </li>";
            } 
        ?>
    </ol>

    <h2>Thses are my fuits in unordered list</h2>
    <ul>
        <?php
        foreach ($fruits as $fruit){
            echo "<li> $fruit </li>";
        }
        ?>
    </ul>
</body>
</html>