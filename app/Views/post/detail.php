<?php 
$pageTitle = htmlspecialchars($post['titulo']) . ' - Blog Graffiti';
require VIEWS_PATH . '/layouts/header.php'; 
?>

<article class="post-detail">
    <h1><?= htmlspecialchars($post['titulo']) ?></h1>
    
    <p class="post-meta">
        Por <?= htmlspecialchars($post['autor']) ?> 
        | <?= date('d/m/Y H:i', strtotime($post['created_at'])) ?>
        <?php if ($post['categoria']): ?>
            | <span class="category"><?= htmlspecialchars($post['categoria']) ?></span>
        <?php endif; ?>
    </p>
    
    <?php if ($post['imagen']): ?>
        <img src="<?= htmlspecialchars($post['imagen']) ?>" alt="<?= htmlspecialchars($post['titulo']) ?>" class="post-image">
    <?php endif; ?>
    
    <div class="post-content">
        <?= nl2br(htmlspecialchars($post['contenido'])) ?>
    </div>
</article>

<section class="comments-section">
    <h2>Comentarios (<?= count($comments) ?>)</h2>
    
    <?php if (isset($_SESSION['user_id'])): ?>
        <form method="POST" action="/comment/create" class="comment-form">
            <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
            <textarea name="contenido" placeholder="Escribe tu comentario..." required></textarea>
            <button type="submit" class="btn">Enviar comentario</button>
        </form>
    <?php else: ?>
        <p><a href="/login">Inicia sesión</a> para comentar.</p>
    <?php endif; ?>
    
    <div class="comments-list">
        <?php foreach ($comments as $comment): ?>
            <div class="comment">
                <p class="comment-author">
                    <strong><?= htmlspecialchars($comment['autor']) ?></strong>
                    <span class="comment-date"><?= date('d/m/Y H:i', strtotime($comment['created_at'])) ?></span>
                </p>
                <p><?= nl2br(htmlspecialchars($comment['contenido'])) ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require VIEWS_PATH . '/layouts/footer.php'; ?>