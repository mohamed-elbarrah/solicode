<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Articles et catégories</title>

</head>

<body>
  <main>

    <section aria-labelledby="categories-title">
      <h2 id="categories-title">Catégories</h2>
      <?php if ($categories): ?>
        <div class="category-list">
          <?php foreach ($categories as $category): ?>
            <div class="category <?= $category['couleur'] ?>">
              <?= $category['libelle'] ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="empty-state">Aucune catégorie pour le moment.</p>
      <?php endif; ?>
    </section>

    <section aria-labelledby="articles-title">
      <h2 id="articles-title">Articles récents</h2>
      <?php if ($articles): ?>
        <div class="article-list">
          <?php foreach ($articles as $article): ?>
            <article class="article-card">
              <span class="article-category <?= $article['categorie_couleur'] ?>">
                <?= htmlspecialchars($article['categorie_libelle'], ENT_QUOTES, 'UTF-8') ?>
              </span>
              <h3><?= htmlspecialchars($article['titre'], ENT_QUOTES, 'UTF-8') ?></h3>
              <p class="article-date">
                <?= htmlspecialchars($article['date_creation'], ENT_QUOTES, 'UTF-8') ?>
              </p>
              <p class="article-content">
                <?= htmlspecialchars($article['contenu'], ENT_QUOTES, 'UTF-8') ?>
              </p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <p class="empty-state">Aucun article pour le moment.</p>
      <?php endif; ?>
    </section>
  </main>
</body>

</html>