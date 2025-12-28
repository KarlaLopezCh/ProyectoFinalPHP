<?php

$host= 'localhost';
$dbname = 'Proyecto_final';
$username = 'root';
$password = '';


try{
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $sql = "DELETE FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sql);

        $statement->execute(['id' => $id]);

        header('Location: index.php');

    }
        
    } catch(PDOException $error){
    echo "Error al conectar a la base de datos" . $error->getMessage();

}

?>