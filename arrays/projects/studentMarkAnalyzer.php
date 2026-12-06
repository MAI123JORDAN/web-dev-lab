<?php
// Goal: Build a PHP program that analyses the marks of several students.

// Student array
$students = [
    [
        "id" => 1,
        "name" => "MAI JORDAN",
        "marks" => [
            "Linear Algrbra" => 20,
            "MERISE" => 18,
            "JAVA" => 20,
            "Analog Electronics" => 15
        ]
    ],
    [
        "id" => 2,
        "name" => "NGONO CLAIRE",
        "marks" => [
            "Linear Algrbra" => 16,
            "MERISE" => 15,
            "JAVA" => 17,
            "Analog Electronics" => 14
        ]
    ],
    [
        "id" => 3,
        "name" => "KAMGA SAMUEL",
        "marks" => [
            "Linear Algrbra" => 14,
            "MERISE" => 16,
            "JAVA" => 15,
            "Analog Electronics" => 13
        ]
    ],
    [
        "id" => 4,
        "name" => "MBARGA BRICE",
        "marks" => [
            "Linear Algrbra" => 12,
            "MERISE" => 14,
            "JAVA" => 16,
            "Analog Electronics" => 11
        ]
    ],
    [
        "id" => 5,
        "name" => "FOTSO MELISSA",
        "marks" => [
            "Linear Algrbra" => 18,
            "MERISE" => 17,
            "JAVA" => 18,
            "Analog Electronics" => 14
        ]
    ],
    [
        "id" => 6,
        "name" => "TCHOUAKE DAVID",
        "marks" => [
            "Linear Algrbra" => 11,
            "MERISE" => 13,
            "JAVA" => 14,
            "Analog Electronics" => 12
        ]
    ],
    [
        "id" => 7,
        "name" => "NDOUMBE SARAH",
        "marks" => [
            "Linear Algrbra" => 15,
            "MERISE" => 16,
            "JAVA" => 15,
            "Analog Electronics" => 14
        ]
    ],
    [
        "id" => 8,
        "name" => "EBONGUE JUNIOR",
        "marks" => [
            "Linear Algrbra" => 9,
            "MERISE" => 12,
            "JAVA" => 13,
            "Analog Electronics" => 10
        ]
    ],
    [
        "id" => 9,
        "name" => "ATANGANA ESTHER",
        "marks" => [
            "Linear Algrbra" => 17,
            "MERISE" => 16,
            "JAVA" => 18,
            "Analog Electronics" => 15
        ]
    ],
    [
        "id" => 10,
        "name" => "BIKOE KEVIN",
        "marks" => [
            "Linear Algrbra" => 13,
            "MERISE" => 11,
            "JAVA" => 14,
            "Analog Electronics" => 12
        ]
    ],
    [
        "id" => 11,
        "name" => "MFOUMOU CHLOE",
        "marks" => [
            "Linear Algrbra" => 15,
            "MERISE" => 14,
            "JAVA" => 16,
            "Analog Electronics" => 13
        ]
    ]
];

// Display all students and thier marks
echo "<h2>Student and thier marks</h2>";
for ($i=0; $i <= count($students) - 7 ; $i++) { 
    # code...
    echo "Name: ". $students[$i]["name"];
    echo
        "<ul>
            <li>Linear Algrbra : {$students[$i]["marks"]["Linear Algrbra"]}</li>
            <li>MERISE : {$students[$i]["marks"]["MERISE"]}</li>
            <li>JAVA : {$students[$i]["marks"]["JAVA"]}</li>
            <li>Analog Electronics : {$students[$i]["marks"]["Analog Electronics"]}</li>
        </ul>";
}

// Calculate each student’s total and average using loops.
$sums = ["Linear Algrbra", "MERISE", "JAVA", "Analog Electronics"];
$averages = ["Linear Algrbra", "MERISE", "JAVA", "Analog Electronics"];

foreach($students as $student){
    $sum += $student["marks"]["Linear Algrbra"];
    $sum += $student["marks"]["MERISE"];
    $sum += $students[$i]["marks"]["JAVA"];
    $sum += $students[$i]["marks"]["Analog Electronics"];
}

?>