<aside class="sidebar">
    <div>
        <div class="brand">
            <div class="brand-logo-box">
                <img src="assets/images/logo-utbm.png" alt="Logo UTBM" class="brand-logo">
            </div>
            <div>
                <h2>UTBM Parking</h2>
                <p>Gestion intelligente</p>
            </div>
        </div>

        <nav class="sidebar-nav">
            <a href="dashboard.php" class="<?= ($activePage ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
            <a href="reservation_ajax.php" class="<?= ($activePage ?? '') === 'reserver' ? 'active' : '' ?>">Réserver</a>
            <a href="mes_reservations.php" class="<?= ($activePage ?? '') === 'mes_reservations' ? 'active' : '' ?>">Mes réservations</a>
            <a href="mon_compte.php" class="<?= ($activePage ?? '') === 'mon_compte' ? 'active' : '' ?>">Mon compte</a>
            <a href="deconnexion.php">Déconnexion</a>
        </nav>
    </div>
</aside>