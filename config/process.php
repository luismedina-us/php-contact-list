<?php

    session_start();

    include_once("connection.php");
    include_once("url.php");

 $data = $_POST;

 // Database modification
 if (!empty($data)) {
   

   // Create contact
   if ($data["type"] === "create") {

      $name = $data["name"];
      $phone = $data["phone"];
      $observations = $data["observations"];

      $query = "INSERT INTO contacts (name, phone, observations) VALUES (:name, :phone, :observations)";

      $stmt = $conn->prepare($query);

      $stmt->bindParam(":name", $name);
      $stmt->bindParam(":phone", $phone);
      $stmt->bindParam(":observations", $observations);

      try{
         $stmt->execute();
         $_SESSION["msg"] = "Contact created successfully!";

      } catch(PDOException $e){
         // Connection error
         $error = $e->getMessage();
         echo "Erro: $error";
      }
   } elseif($data["type"] === "edit"){

      $name = $data["name"];
      $phone = $data["phone"];
      $observations = $data["observations"];
      $id = $data["id"];

      $query = "UPDATE contacts
                SET name = :name, phone = :phone, observations = :observations 
                WHERE id = :id";
      
      $stmt = $conn->prepare($query);
      $stmt->bindParam(":name", $name);
      $stmt->bindParam(":phone", $phone);
      $stmt->bindParam(":observations", $observations);
      $stmt->bindParam(":id", $id);

      try{
         $stmt->execute();
         $_SESSION["msg"] = "Contact updated successfully!";

      } catch(PDOException $e){
         // Connection error
         $error = $e->getMessage();
         echo "Erro: $error";
      }

   } elseif ($data["type"] === "delete"){
       
      $id = $data["id"];
      $query = "DELETE FROM contacts WHERE id = :id";
      $stmt = $conn->prepare($query);
      $stmt->bindParam(":id", $id);

      try{
         $stmt->execute();
         $_SESSION["msg"] = "Contact removed successfully!";

      } catch(PDOException $e){
         // Connection error
         $error = $e->getMessage();
         echo "Erro: $error";
      }
   }

   // Redirect HOME
   header("location:" . $BASE_URL . "../index.php");
 
 // Data selection  
 } else {
   $id;

   if (!empty($_GET)) {
      $id = $_GET["id"];
   }
   // Return a single contact
   if (!empty($id)){
      $query = "SELECT * FROM contacts WHERE id=:id";

      $stmt = $conn->prepare($query);
      $stmt->bindParam(":id", $id);

      $stmt->execute();
      $contact = $stmt->fetch();
      
   }else{
      // Return all contacts
      $contacts = [];

      $query = "SELECT * FROM contacts";

      $stmt = $conn->prepare("$query");

      $stmt->execute();
      $contacts = $stmt->fetchAll();
   }

}

// Close connection
   $conn = null;