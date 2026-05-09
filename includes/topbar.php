<main class="main-content">
    <header class="topbar">
        <div>
            <h1><?= htmlspecialchars($pageHeading ?? 'UTBM Parking') ?></h1>
            <p>Bonjour <?= htmlspecialchars($prenom ?? '') ?> <?= htmlspecialchars($nom ?? '') ?></p>
        </div>
        <div class="topbar-user">
            <span class="role-badge"><?= htmlspecialchars($role ?? '') ?></span>
        </div>
    </header>

    <?php if (!empty($flash)): ?>
        <div class="flash-message flash-<?= htmlspecialchars($flash['type']) ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </div>
    <?php endif; ?>