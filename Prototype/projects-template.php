<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="project-template.css">
  <title>Portfolio projects</title>
</head>

<body>
  <section class="statistics-section" aria-labelledby="statistics-title">
    <h2 id="statistics-title">Project statistics</h2>
    <div class="statistics">
      <div class="statistic-card">
        <span>Total categories</span>
        <strong>
          <?= $categoryCount ?>
        </strong>
      </div>
      <?php foreach ($projectCountsByCategory as $category => $count): ?>
        <div class="statistic-card">
          <span>
            <?= htmlspecialchars($category, ENT_QUOTES, 'UTF-8') ?>
          </span>
          <strong>
            <?= $count ?>
            <?= $count === 1 ? 'project' : 'projects' ?>
          </strong>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="projects-section container">
    <h1>My Projects:</h1>



    <div class="projects">
      <?php foreach ($projects as $project): ?>
        <div class="project">
          <div class="img-project">
            <img src="<?= $project['image'] ?>" alt="<?= $project['image'] ?>">
          </div>

          <div class="content-project">
            <div>
              <h2 class="project-title"><?= $project['title'] ?></h2>
              <p class="project-description"><?= substr($project['description'], 0, 70) ?>...</p>
            </div>

            <div class="meta-data">
              <spn class="project-category"><?= $project['category'] ?></spn>
              <spn class="project-status <?= $project['status'] === "En cours" ? "enCoure" : "termine"; ?>">
                <?= $project['status'] ?>
              </spn>
            </div>

            <div class="technologies-list">
              <?php foreach ($project['technologies'] as $technologie): ?>
                <span class="technologie"><?= $technologie ?></span>
              <?php endforeach ?>
            </div>
          </div>
        </div>

      <?php endforeach; ?>

    </div>

  </section>

</body>

</html>