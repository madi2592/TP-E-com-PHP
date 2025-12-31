<?php
// Supprimer un article 
require_once('connexionDB.php'); // doit créer l'objet 

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Récupérer l'article
    $req = "SELECT image FROM articles WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $req);

    // Supprimer aussi l'image relié à l'enregistrement dans le dossier images pour libérer des ressources
   if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        // Construire le chemin du fichier
        $imagepath = "images/".trim($row['image']);

        // Vérifier que le fichier existe avant de le supprimer
        if (!empty($row['image']) && file_exists($imagepath)) {
            unlink($imagepath); //ceci supprime le fichier 
        }
   }

    $request = ("DELETE FROM articles WHERE id = $id");
    $resultat = mysqli_query($conn,$request);

    if($resultat){
        header("Location:index.php");
    } 

    // Onclick= "return confirm('Voulez-vous supprimer cette enregistrement?)";
    
        

      
}
