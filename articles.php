<!DOCTYPE html>
<html>
<head>
    <title>Derniers articles</title>
</head>
<body>
    <h1>Nos derniers articles</h1>
    
    <?php foreach($articles as $article): ?>
    <article>
        <h2><?= htmlspecialchars($article['titre']) ?></h2>
        <p><?= nl2br(htmlspecialchars($article['contenu'])) ?></p>
        <small>Publié le <?= $article['date_creation'] ?></small>
    </article>
    <?php endforeach; ?>
</body>
</html>