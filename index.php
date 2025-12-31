<!doctype html>
<html lang="fr">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>e-commerce</title>
  </head>
  <body>

  <nav class="navbar navbar-expand-lg navbar-light bg-light p-4">
    <div class="container-fluid">
        <a class="navbar-brand" href="#">Afritech</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

    <div class="collapse navbar-collapse" id="navbarSupportedContent">

        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Article</a>
          </li>

          <li class="nav-item">
          <a class="nav-link" href="#">Categorie</a>
          </li>
        </ul>
        
     </div>
   </div>
  </nav>
    <div class="container">
        <!-- Bouton ajouter juste en haut du tableau -->
        <a href="insert_article.php" target="_blank" class="btn btn-primary ">Ajouter un article</a>
        <table class="table table-bordered table w-150 ms-20 w-auto shadow-lg">
  <thead class="table-info">
    <!-- En tête du tableau  -->
        <tr>
                <th scope="col"class="text-center">#</th>
                <th scope="col"class="text-center">Code Article</th>
                <th scope="col"class="text-center">Image</th>
                <th scope="col"class="text-center">Nom</th>
                <th scope="col"class="text-center">Catégorie</th>
                <th scope="col"class="text-center">Description</th>
                <th scope="col"class="text-center">Prix</th>
                <th scope="col"class="text-center">Quantité</th>
                <th scope="col" class="text-center" >En stock</th>
                <th scope="col" colspan="3" class="text-center">Actions</th>

        </tr>

  </thead>
  <tbody>
    
      <?php 
              require_once('connexionDB.php');
              $request = "SELECT * FROM articles";
              $resultat = mysqli_query($conn,$request);

            if(mysqli_num_rows($resultat)==0){
              //S'il n'existe pas d'article dans la base de donnée, alors on affiche le message:
            $erreur= "Il n'y a aucun article enregristré dans la base de données";
            if (isset($erreur)) {?>
            <div class="alert alert-danger" role="alert">
              <?php echo $erreur;?>
              </div> <?php } 

              }else{
              //sinon afficher tous les articles.
              while($row = mysqli_fetch_assoc($resultat)){ 
                
              // echo 'images/'.trim($row['image']);

              

      ?>
        
        
        <tr>
              <td style="width:50px;"><?= $row['id']?></td>
              <td><?= $row['codea']?></td>
              <td><img src="<?php echo "images/".trim($row['image']);?>" style="width:100px; height:90px"></td>
              <td class=""><?= $row['nom']?></td>
              <td><?= $row['categorie']?></td>
              <td class="text-truncate" style="max-width: 250px;" rowspan="1"><?= $row['description']?></td>
              <td class="text-center"><?= $row['prix']." "."Dhs"?></td>
              <td class="text-center"><?= $row['quantite']?></td>
              <td><?= $row['enstock']?></td>
                
              <td>
                    <!-- Bouton Modifier -->
                  <a href="update_art.php?id=<?=$row['id']?>" class="btn btn-warning">
                    <svg xmlns="http://www.w3.org/2000/svg" 
                      width="16"
                      height="16"
                      fill="currentColor"
                      class="bi bi-pencil-square"
                      viewBox="0 0 16 16">
                      <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                      <path fill-rule="evenodd" 
                      d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                    </svg>
                </a>
              </td>

            <td>
                  <!-- Bouton Supprimer -->
              <a href="delete_art.php?id=<?= $row['id']?>" class="btn btn-danger" onclick="return confirm('Voulez-vous supprimer <?=$row['nom'] ?>')";>
                <svg xmlns="http://www.w3.org/2000/svg"
                   width="16"
                   height="16"
                  fill="currentColor"
                  class="bi bi-archive"
                  viewBox="0 0 16 16">
                  <path d="M0 2a1 1 0 0 1 1-1h14a1 1 0 0 1 1 1v2a1 1 0 0 1-1 1v7.5a2.5 2.5 0 0 1-2.5 2.5h-9A2.5 2.5 0 0 1 1 12.5V5a1 1 0 0 1-1-1zm2 3v7.5A1.5 1.5 0 0 0 3.5 14h9a1.5 1.5 0 0 0 1.5-1.5V5zm13-3H1v2h14zM5 7.5a.5.5 0 0 1 .5-.5h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1-.5-.5"/>
                </svg>
              </a>
            </td>
              
          <td>
                  <!-- Bouton  -->
            <a href="" class="btn btn-info">
              <svg xmlns="http://www.w3.org/2000/svg" 
                  width="16"
                  height="16"
                  fill="currentColor"
                  class="bi bi-zoom-in"
                  viewBox="0 0 16 16">
                  <path fill-rule="evenodd" d="M6.5 12a5.5 5.5 0 1 0 0-11 5.5 5.5 0 0 0 0 11M13 6.5a6.5 6.5 0 1 1-13 0 6.5 6.5 0 0 1 13 0"/>
                  <path d="M10.344 11.742q.044.06.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1 1 0 0 0-.115-.1 6.5 6.5 0 0 1-1.398 1.4z"/>
                  <path fill-rule="evenodd" 
                  d="M6.5 3a.5.5 0 0 1 .5.5V6h2.5a.5.5 0 0 1 0 1H7v2.5a.5.5 0 0 1-1 0V7H3.5a.5.5 0 0 1 0-1H6V3.5a.5.5 0 0 1 .5-.5"/>
              </svg>
            </a>
          </td>   
        </tr>
          <?php
          }
        }
      ?>

    
  </tbody>
</table>
        
    </div>
    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>


  

  </body>
</html>