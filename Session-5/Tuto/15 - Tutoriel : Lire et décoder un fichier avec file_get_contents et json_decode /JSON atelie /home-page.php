<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>JSON Atelier</title>
</head>

<body>

  <section class="global-statistics container">
    <div class="statistique">
      <h3>total livres</h3>
      <h1>10</h1>
    </div>

    <div class="statistique">
      <h3>Disponible livres</h3>
      <h1><?= count($disponibleBooks) ?></h1>
    </div>

    <div class="statistique">
      <h3>publier apre 2010</h3>
      <h1><?= count($booksByDate) ?></h1>
    </div>
  </section>

  <section class="container">
    <h2 class="catigory-title">categories</h2>
    <div class="categories-statistics">
      <div class="catigory">
        <h3>Roman <p><?= $catRoman ?></p>
        </h3>
      </div>

      <div class="catigory">
        <h3>Fiction <p><?= $catFiction ?></p>
        </h3>

      </div>

      <div class="catigory">
        <h3>Thriller <p><?= $catThriller ?></p>
        </h3>

      </div>
    </div>

  </section>



  <section class="list-books">
    <div class="container">
      <h2 class="ma-biblio-title">Ma bibliotheque</h2>
      <p class="ma-biblio-des">livres publies apres 2010</p>

      <div class="books">
        <!-- get books published after 2010 -->
        <?php foreach ($booksByDate as $book): ?>
          <div class="book">
            <div class="global-info">
              <div class="icon"><svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" viewBox="0 0 24 24"
                  fill="none" stroke="#2680E8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
                  class="lucide lucide-book-open-text preview-icon">
                  <path d="M12 5v16" />
                  <path d="M16 13h2" />
                  <path d="M16 9h2" />
                  <path
                    d="M20.001 19A2 2 0 0 0 22 17V5a2 2 0 0 0-1.999-2L16 3.002A5 5 0 0 0 12 5a5 5 0 0 0-4-2H4a2 2 0 0 0-2 2v12a2 2 0 0 0 1.999 2H8a5 5 0 0 1 4 2 5 5 0 0 1 4-2z" />
                  <path d="M6 13h2" />
                  <path d="M6 9h2" />
                </svg></div>

              <div class="info-book">
                <h3 class="title"><?= $book["titre"]; ?></h3>
                <div><span class="author"><?= $book["auteur"]; ?></span> • <span class="category">
                    <?= $book["categorie"]; ?>
                  </span>
                </div>

              </div>
            </div>
            <button class="status <?= $book["disponibilite"] ? 'disponible' : 'on-print'; ?>">●
              <?= $book["disponibilite"] ? 'Disponible' : 'Emprunté'; ?></button>
          </div>
        <?php endforeach; ?>

      </div>
    </div>
  </section>

</body>

</html>