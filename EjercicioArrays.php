<!DOCTYPE html>
<html>
<body>
<pre>

<?php
echo "EJERCICIO 1". "<br>"."<br>";


$ejercicio1 = array("dato 1º"=>"Sara", "dato 2º"=>"Martinez", "dato 3º"=>23, "dato 4º"=>"Barcelona");

foreach ($ejercicio1 as $x => $y) {
  echo "$x: $y <br>";
}
"<br>";
echo "EJERCICIO 2"."<br>"."<br>";

$ejercicio2 = array("Nombre"=>"Sara", "Apellidos"=>"Martinez", "Edad"=>23, "Ciudad"=>"Barcelona");

foreach ($ejercicio2 as $x => $y) {
  echo "$x: $y <br>";
}
"<br>";

echo "EJERCICIO 3"."<br>"."<br>";


$ejercicio3 = array("dato 1º"=>"Sara", "dato 2º"=>"Martinez", "dato 3º"=>24, "dato 4º"=>"Barcelona");

foreach ($ejercicio3 as $x => $y) {
  echo "$x: $y <br>";
}
"<br>";

echo "EJERCICIO 4"."<br>"."<br>";


$e = array("Sara", "Martinez", 24);
echo var_dump($e) . "<br>";
"<br>";

echo "EJERCICIO 5"."<br>"."<br>";


    $letters = "a,b,c,d,e,f";
    $letters_array = explode(",", $letters);
 
    rsort($letters_array);
 
    $count = count($letters_array);
 
    for ($i = 0; $i < $count; $i++) {
       
        $letter = $count - $i;
        $letters = $letters_array[$i];
 
        echo "letras " . $letter . "º: " . $letters . "<br>";
    }
 
    echo "<br>";

"<br>";
echo "EJERCICIO 6"."<br>"."<br>";


echo "notas alumnos: " . "<br>";

$notas = ["Miguel" => 5,"Luis"   => 7,"Marta"  => 10,"Isabel" => 8,"Aitor"  => 4,"Pepe"   => 1];


arsort($notas);


foreach ($notas as $alumno => $nota) {
    echo $alumno . ": " . $nota . "<br>";
}

"<br>";
echo "EJERCICIO 7"."<br>"."<br>";


$alumnos = ["Marta" => 7,"Isabel" => 6,"Luis" => 5,"Pedro" => 4,"Ana" => 7];


$media = array_sum($alumnos) / count($alumnos);


echo "Media de las notas: " . number_format($media, 2) . "<br><br>";

echo "Alumnos con nota por encima de la media:<br>";


foreach ($alumnos as $nombre => $nota) {
    if ($nota > $media) {
        echo $nombre . "<br>";
    }
}

"<br>";
echo "EJERCICIO 8"."<br>"."<br>";


$alumnos = [
    ["nombre" => "Juan", "nota" => 7],
    ["nombre" => "Marta", "nota" => 10],
    ["nombre" => "Luis", "nota" => 8],
    ["nombre" => "Ana", "nota" => 9]
];

$mejorNota = -1;
$mejorAlumno = "";

foreach ($alumnos as $alumno) {
    if ($alumno["nota"] > $mejorNota) {
        $mejorNota = $alumno["nota"];
        $mejorAlumno = $alumno["nombre"];
    }
}

echo "La nota más alta es $mejorNota y el mejor alumno es $mejorAlumno";
?>

</pre>
</body>
</html>