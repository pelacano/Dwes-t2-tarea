<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
</body>
</html>

<?php

require './clases/Miembro.php';
require './clases/Alumno.php';
require './clases/Profesor.php';
require './clases/Asignatura.php';

$alumnos = Alumno::crearAlumnoDeMuestra();
$profesores = Profesor::crearProfesoresDeMuestra();
$asignaturas = Asignatura::crearAsignaturaDeMuestra();

$alumnos[0]->matricularEnAsignatura($asignaturas[0]);
$alumnos[1]->matricularEnAsignatura($asignaturas[0]);
$alumnos[1]->matricularEnAsignatura($asignaturas[1]);
$alumnos[2]->matricularEnAsignatura($asignaturas[0]);
$alumnos[2]->matricularEnAsignatura($asignaturas[2]);
$alumnos[3]->matricularEnAsignatura($asignaturas[0]);
$alumnos[4]->matricularEnAsignatura($asignaturas[0]);
$alumnos[4]->matricularEnAsignatura($asignaturas[1]);
$alumnos[4]->matricularEnAsignatura($asignaturas[2]);
$alumnos[5]->matricularEnAsignatura($asignaturas[0]);
$alumnos[6]->matricularEnAsignatura($asignaturas[1]);
$alumnos[6]->matricularEnAsignatura($asignaturas[1]);
$alumnos[7]->matricularEnAsignatura($asignaturas[2]);
$alumnos[8]->matricularEnAsignatura($asignaturas[1]);
$alumnos[9]->matricularEnAsignatura($asignaturas[0]);

$alumnosMenores23 = array_filter($alumnos, function($alumno){
    return $alumno->getEdad() <= 23;
});

//print_r($alumnosMenores23);

$alumnosConDosAsignaturas = array_filter($alumnos, function($alumno){
    return count($alumno->getAsignatura()) >= 2;
});

//var_dump($alumnosConDosAsignaturas);

$asignaturasConAlumnos = array_filter($asignaturas, function($asignatura) use ($alumnos){
    foreach($alumnos as $alumno){
        foreach($alumno->getAsignatura() as $asignaturaAlumno){
            if($asignaturaAlumno == $asignatura){
                return true;
            }
        }
    }
});
?>

<h1>Alumnos</h1>
<ul>
    <?php
    foreach($alumnos as $alumno){
        ?>
    <li><?php echo $alumno ?></li>
    <?php
    }
    ?>
</ul>

<h1>Profesores</h1>
<ul>
    <?php
    foreach($profesores as $profesor){
        ?>
    <li><?php echo $profesor ?></li>
    <?php
    }
    ?>
</ul>

<h1>Asignaturas</h1>
<ul>
    <?php
    foreach($asignaturas as $asignatura){
        ?>
    <li><?php echo $asignatura ?></li>
    <?php
    }
    ?>
</ul>
<h1>Alumnos ≤ 23 </h1>
<ul>
<?php foreach($alumnosMenores23 as $alumno){ ?>
    <li><?= $alumno ?></li>
<?php }; ?>
</ul>
 
<h1>Alumnos con al menos dos asignaturas</h1>
<ul>
<?php foreach($alumnosConDosAsignaturas as $alumno){?>
    <li><?= $alumno ?></li>
<?php }; ?>
</ul>
 
<h1>Asignaturas con algún alumno matriculado</h1>
<ul>
<?php foreach($asignaturasConAlumnos as $asignatura){ ?>
    <li><?= $asignatura ?></li>
<?php }; ?>
</ul>
 