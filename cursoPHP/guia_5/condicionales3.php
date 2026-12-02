<?php 
$dia = "sábado";
$resultado = match($dia) {
    "sábado" => "voy a estudiar PHP",
    "viernes" => "voy a la fiesta",
    "domingo" => "voy a descansar",
    default => "voy a la universidad",    
};
echo $resultado;
?>