<?php

$host= 'localhost';
$dbname = 'Proyecto_final';
$username = 'root';
$password = '';


try{
    $conexion = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);

    if(isset($_GET['id'])){

        $id = $_GET['id'];

        $sqlSelect = "SELECT * FROM usuarios WHERE id = :id";
        $statement = $conexion->prepare($sqlSelect);
        $statement->execute(['id' => $id]);
        $usuario= $statement->fetch();

        if($_SERVER['REQUEST_METHOD'] == 'POST'){

            $nombre = $_POST['nombre'];
            $email = $_POST['email'];
            
            $sqlUpdate = "UPDATE usuarios SET nombre= :nombre, email = :email WHERE id = :id";

            $statementUpdate = $conexion->prepare($sqlUpdate);

            $statementUpdate->execute([
                'id' => $id,
                'nombre'=> $nombre,
                'email' => $email


            ]);  
            header('Location: index.php');
        exit;
        }

      
       require 'editar.view.php';
       

    }  
    else{
        header('Location: index.php');
        exit;        
    }    
    
}catch(PDOException $error){
    echo "Error al conectar a la base de datos" . $error->getMessage();
}

?>