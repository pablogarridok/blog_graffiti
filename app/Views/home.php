<?php 
$pageTitle = 'Inicio - Blog Graffiti';
require VIEWS_PATH . '/layouts/header.php'; 
?>

<h1>Blog de Graffiti</h1>

<?php if (empty($posts)): ?>
    <p>No hay posts disponibles.</p>
<?php else: ?>
    <div class="posts-grid">
        <?php foreach ($posts as $post): ?>
            <article class="post-card">
                <?php if ($post['imagen']): ?>
                    <img src="<?= htmlspecialchars($post['imagen']) ?>" alt="<?= htmlspecialchars($post['titulo']) ?>">
                <?php endif; ?>
                
                <h2>
                    <a href="/post/<?= $post['id'] ?>">
                        <?= htmlspecialchars($post['titulo']) ?>
                    </a>
                </h2>
                
                <p class="post-meta">
                    Por <?= htmlspecialchars($post['autor']) ?> 
                    | <?= date('d/m/Y', strtotime($post['created_at'])) ?>
                    <?php if ($post['categoria']): ?>
                        | <span class="category"><?= htmlspecialchars($post['categoria']) ?></span>
                    <?php endif; ?>
                </p>
                
                <p><?= htmlspecialchars(substr($post['contenido'], 0, 150)) ?>...</p>
                
                <a href="/post/<?= $post['id'] ?>" class="btn">Leer más</a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<?php require VIEWS_PATH . '/layouts/footer.php'; ?>