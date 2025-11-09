<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./bootstrap/css/bootstrap.min.css">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <?php include("header.php") ?>
        <main class="mt-2">
            <div class="row">
                <div class="col">
                    <h1 class="mt-2">Bienvenu sur motre plateforme d'enrollement <span>CDWFS-IUC</span></h1>
                    <p class="mt-2">
                        Les vidéos vous permettent de faire passer votre message de façon convaincante. 
                        Quand vous cliquez sur Vidéo en ligne, vous pouvez coller le code incorporé de 
                        la vidéo que vous souhaitez ajouter. Vous pouvez également taper un mot-clé pour 
                        rechercher en ligne la vidéo qui convient le mieux à votre document. Pour donner un 
                        aspect professionnel à votre document, Word offre des conceptions d’en-tête, de pied 
                        de page, de page de garde et de zone de texte qui se complètent mutuellement. Vous pouvez 
                        pas exemple ajouter une page de garde, un en-tête et une barre latérale identiques.
                        
                    </p>
                    <div class="row">
                        <div class="col-sm-4">
                            <a href="#" class="btn btn-success">Première Année</a>
                        </div>
                        <div class="col-sm-4"></div>
                        <div class="col-sm-4">
                            <a href="#" class="btn btn-success">Troisième Année</a>
                        </div>
                    </div>
                    <p class="mt-2">
                        Cliquez sur Insérer et sélectionnez les éléments de votre choix dans les différentes galeries
                    </p>
                </div>
                <div class="col">
                    <div id="carouselExample" class="carousel slide">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="./images/reunion.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="./images/reunion1.jpg" class="d-block w-100" alt="...">
                            </div>
                            <div class="carousel-item">
                                <img src="./images/reunion2.jpg" class="d-block w-100" alt="...">
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                </div>
            </div>
        </main>
        <?php include("footer.php") ?>
    </div>
    <script src="./bootstrap/js/bootstrap.min.js"></script>
</body>
</html>