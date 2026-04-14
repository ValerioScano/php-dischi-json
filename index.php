<?php
require_once "server.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>I miei dischi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <header>
        <div class="text-center p-5 bg-dark text-white">
            <h1>I miei dischi</h1>
        </div>
    </header>
    
    <main class="bg-secondary-subtle">
        <div class="container">
            <div class="row p-5">
                <?php
                foreach ($dischi as $disco) {
                    echo '
                    <div class="col-md-4 mb-4">
                        <div class="card h-100">
                            <img src="' . $disco['url_cover'] . '" class="card-img-top" alt="' . $disco['titolo'] . '">
                            <div class="card-body">
                                <h5 class="card-title">' . $disco['titolo'] . '</h5>
                                <p class="card-text">
                                    <strong>' . $disco['artista'] . '</strong><br>
                                    Anno: ' . $disco['anno_pubblicazione'] . '<br>
                                    Genere: ' . $disco['genere'] . '
                                </p>
                            </div>
                        </div>
                    </div>';
                }
                ?>
            </div>

            <div class="row p-5 flex-row-column align-items-center">
                <form action="#" method="POST">
                    <input type="text" name="titolo" placeholder="Titolo" required>
                    <input type="text" name="artista" placeholder="Artista" required>
                    <input type="url" name="url_cover" placeholder="URL copertina">
                    <input type="number" name="anno_pubblicazione" placeholder="Anno" required>
                    <input type="text" name="genere" placeholder="Genere" required>
                    <button type="submit">Salva disco</button>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>