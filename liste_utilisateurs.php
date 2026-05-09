<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

if (!in_array($_SESSION['role'], ['admin', 'super_admin'])) {
    setFlashMessage('error', "Accès refusé. Cette page est réservée à l'administration.");
    header("Location: dashboard.php");
    exit;
}

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];
$utilisateur_connecte_id = $_SESSION['utilisateur_id'];
$flash = getFlashMessage();

$sort = $_GET['sort'] ?? 'id_desc';

$sortOptions = [
    'id_desc' => 'id DESC',
    'id_asc' => 'id ASC',
    'nom_asc' => 'nom ASC',
    'nom_desc' => 'nom DESC',
    'prenom_asc' => 'prenom ASC',
    'prenom_desc' => 'prenom DESC',
    'role_asc' => 'role ASC',
    'role_desc' => 'role DESC',
    'date_desc' => 'date_creation DESC',
    'date_asc' => 'date_creation ASC'
];

$orderBy = $sortOptions[$sort] ?? 'id DESC';

$sql = "SELECT id, nom, prenom, email, role, date_creation
        FROM utilisateur
        ORDER BY $orderBy";

$stmt = $pdo->query($sql);
$utilisateurs = $stmt->fetchAll();

$pageTitle = 'Liste des utilisateurs - UTBM Parking';
$pageHeading = 'Liste des utilisateurs';
$activePage = 'utilisateurs';

require_once "includes/layout_start.php";
require_once "includes/sidebar_admin.php";
require_once "includes/topbar.php";
?>

<section class="panel">
    <div class="panel-header">
        <h2>Gestion des utilisateurs</h2>
        <a href="ajouter_utilisateur.php" class="btn-primary">+ Ajouter un utilisateur</a>
    </div>

    <form method="GET" action="liste_utilisateurs.php" class="modern-form filter-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="sort">Trier par</label>
                <select name="sort" id="sort">
                    <option value="id_desc" <?= $sort === 'id_desc' ? 'selected' : '' ?>>Plus récents d'abord</option>
                    <option value="id_asc" <?= $sort === 'id_asc' ? 'selected' : '' ?>>Plus anciens d'abord</option>
                    <option value="nom_asc" <?= $sort === 'nom_asc' ? 'selected' : '' ?>>Nom A → Z</option>
                    <option value="nom_desc" <?= $sort === 'nom_desc' ? 'selected' : '' ?>>Nom Z → A</option>
                    <option value="prenom_asc" <?= $sort === 'prenom_asc' ? 'selected' : '' ?>>Prénom A → Z</option>
                    <option value="prenom_desc" <?= $sort === 'prenom_desc' ? 'selected' : '' ?>>Prénom Z → A</option>
                    <option value="role_asc" <?= $sort === 'role_asc' ? 'selected' : '' ?>>Rôle A → Z</option>
                    <option value="role_desc" <?= $sort === 'role_desc' ? 'selected' : '' ?>>Rôle Z → A</option>
                    <option value="date_desc" <?= $sort === 'date_desc' ? 'selected' : '' ?>>Date décroissante</option>
                    <option value="date_asc" <?= $sort === 'date_asc' ? 'selected' : '' ?>>Date croissante</option>
                </select>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Appliquer le tri</button>
            <a href="liste_utilisateurs.php" class="btn-secondary">Réinitialiser</a>
        </div>
    </form>

    <?php if (count($utilisateurs) > 0): ?>
        <div class="table-wrapper">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Prénom</th>
                        <th>Email</th>
                        <th>Rôle</th>
                        <th>Date de création</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($utilisateurs as $utilisateur): ?>
                        <tr>
                            <td><?= htmlspecialchars($utilisateur['id']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['nom']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['prenom']) ?></td>
                            <td><?= htmlspecialchars($utilisateur['email']) ?></td>
                            <td>
                                <?php if ($utilisateur['role'] === 'super_admin'): ?>
                                    <span class="status-badge role-admin-badge">super_admin</span>
                                <?php elseif ($utilisateur['role'] === 'admin'): ?>
                                    <span class="status-badge role-admin-badge">admin</span>
                                <?php elseif ($utilisateur['role'] === 'etudiant'): ?>
                                    <span class="status-badge role-student-badge">etudiant</span>
                                <?php elseif ($utilisateur['role'] === 'enseignant'): ?>
                                    <span class="status-badge role-teacher-badge">enseignant</span>
                                <?php elseif ($utilisateur['role'] === 'personnel'): ?>
                                    <span class="status-badge role-staff-badge">personnel</span>
                                <?php else: ?>
                                    <span class="status-badge role-visitor-badge">visiteur</span>
                                <?php endif; ?>
                            </td>
                            <td><?= htmlspecialchars($utilisateur['date_creation']) ?></td>
                            <td>
                                <div class="table-actions">
                                    <?php
                                    $peutSupprimer = false;

                                    if ((int)$utilisateur['id'] !== (int)$utilisateur_connecte_id) {
                                        if ($role === 'super_admin') {
                                            if ($utilisateur['role'] !== 'super_admin') {
                                                $peutSupprimer = true;
                                            }
                                        } elseif ($role === 'admin') {
                                            if (!in_array($utilisateur['role'], ['admin', 'super_admin'])) {
                                                $peutSupprimer = true;
                                            }
                                        }
                                    }
                                    ?>

                                    <?php if ($peutSupprimer): ?>
                                        <a class="action-link delete-link"
                                           href="supprimer_utilisateur.php?id=<?= urlencode($utilisateur['id']) ?>"
                                           onclick="return confirm('Voulez-vous vraiment supprimer cet utilisateur ?');">
                                           Supprimer
                                        </a>
                                    <?php else: ?>
                                        <span class="muted-text">Aucune action</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <p>Aucun utilisateur trouvé.</p>
    <?php endif; ?>
</section>

<?php require_once "includes/layout_end.php"; ?>