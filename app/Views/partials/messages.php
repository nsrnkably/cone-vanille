<?php if (!empty($flash)): ?>
    <div role="status">
        <p><?= e($flash['message']) ?></p>
    </div>
<?php endif; ?>