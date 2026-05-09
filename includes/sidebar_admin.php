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
            <a href="liste_utilisateurs.php" class="<?= ($activePage ?? '') === 'utilisateurs' ? 'active' : '' ?>">Utilisateurs</a>
            <a href="liste_parkings.php" class="<?= ($activePage ?? '') === 'parkings' ? 'active' : '' ?>">Parkings</a>
            <a href="liste_places.php" class="<?= ($activePage ?? '') === 'places' ? 'active' : '' ?>">Places</a>
            <a href="liste_reservations_admin.php" class="<?= ($activePage ?? '') === 'reservations' ? 'active' : '' ?>">Réservations</a>
            <a href="deconnexion.php">Déconnexion</a>
        </nav>
    </div>
</aside>