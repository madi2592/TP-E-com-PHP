<!doctype html>
<html lang="fr">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

    <title>Ajouter article</title>
  </head>
  <body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">AfricaTech</a>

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
        
    </div>
  </div>
</nav>
    
<div class="container">
    
    <h1 class="text-center">Ajout Article</h1>
        <?php if (isset($message)) {?>
        <div class="alert alert-success" role="alert">
            <?php echo $message;?>
        </div> <?php } ?>

         <?php if (isset($error)) {?>
        <div class="alert alert-danger" role="alert">
            <?php echo $error;?>
        </div> <?php } ?>
        
        
<form action="" method="POST" enctype="multipart/form-data">
        
        <div class="mb-3">
            
            <label for="codea" class="form-label">Code Article</label>
            <input type="text" required placeholder="Entrer le SKU article" class="form-control" id="codea" name="codea">
            
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Image</label>
            <input type="file" class="form-control" id="image" name="image">
        </div>

        <div class="mb-3">
            <label for="nom" class="form-label">Nom Article</label>
            <input type="text" required placeholder="Entrer le nom de l'article" class="form-control" id="noma" name="noma">
        </div>
        <div class="mb-3">
        <select class="form-select" aria-label="Default select example" id="categorie" name="categorie">
                <option selected required>--Sélect catégorie--</option>
                <option value="Telephone">Téléphone</option>
                <option value="Accessoire">Accessoire</option>
                <option value="Ordinateur">Ordinateur</option>
        </select>
        </div>
        <div class="mb-3">
            <div class="form-floating">
                <textarea class="form-control" placeholder="Leave a comment here" name="description" id="description" style="height: 100px"></textarea>
                <label for="floatingTextarea2">Description</label>
            </div>
        </div>
        
        <div class="mb-3">
            <label for="prix" class="form-label">Prix</label>
            <input type="number" required class="form-control" id="prix" name="prix">
        </div>
        <div class="mb-3">
            <label for="codea" class="form-label">Quantité</label>
            <input type="number"  required class="form-control" id="quantite" name="quantite">
        </div>
        <div class="mb-3">
            En stock?
            <div class="form-check">
                <input class="form-check-input" type="radio" value="Oui" name="enstock" id="enstock">
                <label class="form-check-label" for="stock">
                    Oui
                </label>
                </div>
                <div class="form-check">
                <input class="form-check-input" type="radio" value="Non" name="enstock" id="enstock" checked>
                <label class="form-check-label" for="stock">
                    Non
                </label>
                </div>
            </div>

        <div class="mb-3">
        <button type="submit" class="btn btn-primary" name="Enregistrer">Enregistrer</button>
        </div>
</form>
    </div>

    

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" 
    integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM"
     crossorigin="anonymous">
    </script>

  

 
     <?php 
        if (isset($_POST['Enregistrer'])){

            //Récupération et sécurisation des data

            $codea = htmlspecialchars($_POST['codea']);

                    //traitement de l'image
            
            $nomfichier = $_FILES["image"]["name"];
            $sizefichier = $_FILES["image"]["size"];
            $typefichier = $_FILES["image"]["type"];
            $nomtempfichier = $_FILES["image"]["tmp_name"];
            $chemin = "/images";
            move_uploaded_file($_FILES["image"]["tmp_name"],"images/$nomfichier");

                    //Les champs restants
            $noma = htmlspecialchars($_POST['noma']);
            $categorie = htmlspecialchars($_POST['categorie']);
            $description = htmlspecialchars($_POST['description']);
            $prix = htmlspecialchars($_POST['prix']);
            $quantite = htmlspecialchars($_POST['quantite']);
            $enstock = htmlspecialchars($_POST['enstock']);
            
                    //Connexion à la base de données (connexionDB.php)
            require_once('connexionDB.php');

                    //Création d'article.

            $request ="INSERT INTO articles (codea,image,nom,categorie,description,prix,quantite,enstock) VALUES ('$codea', ' $nomfichier', '$noma','$categorie',' $description', '$prix', '$quantite','$enstock')";

                 $resultat = mysqli_query($conn,$request);

            if ($resultat){
            
                $message = "L'article $noma est ajouté avec succès !";
                
            }else{
                $error = "Echec d'ajout à la base de données. Vérifiez et rééssayer";
                
            }
            
            

        }

      ?>
  </body>
</html>

  