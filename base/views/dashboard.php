<?php require ROOT . '/views/layout.php'; ?>

<div class="page-header">
    <h1 class="page-header__title">Painel</h1>
</div>

<?php if ($sucesso = Session::getFlash('sucesso')): ?>
    <div class="alert alert--success"><?= htmlspecialchars($sucesso) ?></div>
<?php endif; ?>

<div class="card">
    <div class="card__body" style="text-align:center;padding:3rem 1rem;">
        <p style="color:#888;margin-bottom:1rem;">Seu app está pronto. Abra o terminal e descreva o que quer construir.</p>
        <code style="background:#f5f5f4;padding:.4rem .8rem;border-radius:6px;font-size:.875rem;">claude</code>
    </div>
</div>

<?php require ROOT . '/views/layout_fim.php'; ?>
