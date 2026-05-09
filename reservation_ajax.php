<?php
session_start();
require_once "config/database.php";
require_once "includes/flash.php";

if (!isset($_SESSION['utilisateur_id'])) {
    header("Location: connexion.php");
    exit;
}

$flash = getFlashMessage();

$prenom = $_SESSION['prenom'];
$nom = $_SESSION['nom'];
$role = $_SESSION['role'];

$sqlParkings = "SELECT id, nom FROM parking ORDER BY nom ASC";
$stmtParkings = $pdo->query($sqlParkings);
$parkings = $stmtParkings->fetchAll();

$pageTitle = 'Réservation dynamique - UTBM Parking';
$pageHeading = 'Réserver une place';
$activePage = 'reserver';

require_once "includes/layout_start.php";
require_once "includes/sidebar_user.php";
require_once "includes/topbar.php";
?>

<section class="panel form-panel">
    <div class="panel-header">
        <h2>Recherche dynamique des places disponibles</h2>
    </div>

    <form id="searchForm" class="modern-form">
        <div class="form-grid">
            <div class="form-group-modern">
                <label for="parking_id">Parking</label>
                <select id="parking_id" name="parking_id" required>
                    <option value="">-- Choisir un parking --</option>
                    <?php foreach ($parkings as $parking): ?>
                        <option value="<?= htmlspecialchars($parking['id']) ?>">
                            <?= htmlspecialchars($parking['nom']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group-modern">
                <label for="date_reservation">Date</label>
                <input type="date" id="date_reservation" name="date_reservation" min="<?= date('Y-m-d') ?>" required>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group-modern">
                <label for="heure_debut">Heure de début</label>
                <input type="time" id="heure_debut" name="heure_debut" required>
            </div>

            <div class="form-group-modern">
                <label for="heure_fin">Heure de fin</label>
                <input type="time" id="heure_fin" name="heure_fin" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Rechercher</button>
        </div>
    </form>

    <div id="ajaxFeedback" class="ajax-feedback" style="display: none;"></div>

    <div id="resultsSection" class="results-section" style="display: none;">
        <div class="results-summary-card">
            <div class="results-summary-left">
                <span class="results-summary-label">Résultats de recherche</span>
                <h3 id="resultsTitle">Places du parking</h3>
                <p id="resultsSubtitle">Voici les places correspondant à votre recherche.</p>
            </div>

            <div class="results-summary-right">
                <div class="results-count-box">
                    <span class="results-count-number" id="resultsCount">0</span>
                    <span class="results-count-text">place(s)</span>
                </div>
            </div>
        </div>

        <section class="panel inner-results-panel">
            <div class="panel-header">
                <h2>Liste des places</h2>
            </div>

            <div class="table-wrapper">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Numéro</th>
                            <th>Type</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="placesResultsBody"></tbody>
                </table>
            </div>
        </section>
    </div>
</section>

<script>
    const searchForm = document.getElementById('searchForm');
    const ajaxFeedback = document.getElementById('ajaxFeedback');
    const resultsSection = document.getElementById('resultsSection');
    const placesResultsBody = document.getElementById('placesResultsBody');
    const resultsTitle = document.getElementById('resultsTitle');
    const resultsSubtitle = document.getElementById('resultsSubtitle');
    const resultsCount = document.getElementById('resultsCount');

    searchForm.addEventListener('submit', function (e) {
        e.preventDefault();

        const parkingId = document.getElementById('parking_id').value;
        const dateReservation = document.getElementById('date_reservation').value;
        const heureDebut = document.getElementById('heure_debut').value;
        const heureFin = document.getElementById('heure_fin').value;

        ajaxFeedback.textContent = '';
        ajaxFeedback.style.display = 'none';
        ajaxFeedback.className = 'ajax-feedback';

        resultsSection.style.display = 'none';
        placesResultsBody.innerHTML = '';
        resultsTitle.textContent = 'Places du parking';
        resultsSubtitle.textContent = 'Voici les places correspondant à votre recherche.';
        resultsCount.textContent = '0';

        if (!parkingId || !dateReservation || !heureDebut || !heureFin) {
            ajaxFeedback.textContent = 'Merci de remplir tous les champs.';
            ajaxFeedback.style.display = 'block';
            ajaxFeedback.className = 'ajax-feedback ajax-error';
            return;
        }

        ajaxFeedback.textContent = 'Chargement des places...';
        ajaxFeedback.style.display = 'block';
        ajaxFeedback.className = 'ajax-feedback ajax-info';

        const url = `api_disponibilite_places.php?parking_id=${encodeURIComponent(parkingId)}&date_reservation=${encodeURIComponent(dateReservation)}&heure_debut=${encodeURIComponent(heureDebut)}&heure_fin=${encodeURIComponent(heureFin)}`;

        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (!data.success) {
                    ajaxFeedback.textContent = data.message;
                    ajaxFeedback.style.display = 'block';
                    ajaxFeedback.className = 'ajax-feedback ajax-error';
                    return;
                }

                ajaxFeedback.style.display = 'none';

                resultsTitle.textContent = `Places – ${data.parking}`;
                resultsSubtitle.textContent = `Créneau sélectionné : ${dateReservation} de ${heureDebut} à ${heureFin}`;
                resultsCount.textContent = data.places.length;

                if (data.places.length === 0) {
                    ajaxFeedback.textContent = `Aucune place trouvée pour ${data.parking}.`;
                    ajaxFeedback.style.display = 'block';
                    ajaxFeedback.className = 'ajax-feedback ajax-warning';
                    return;
                }

                data.places.forEach(place => {
                    const row = document.createElement('tr');

                    let actionHtml = '';
                    let etatAffiche = '';

                    if (parseInt(place.disponible) === 1) {
                        const reserveUrl = `reserver_place.php?id=${encodeURIComponent(place.id)}&parking_id=${encodeURIComponent(parkingId)}&date_reservation=${encodeURIComponent(dateReservation)}&heure_debut=${encodeURIComponent(heureDebut)}&heure_fin=${encodeURIComponent(heureFin)}`;

                        actionHtml = `<a class="btn-primary btn-small" href="${reserveUrl}">Réserver</a>`;
                        etatAffiche = `<span class="status-badge state-libre">Disponible</span>`;
                    } else {
                        actionHtml = `<button class="btn-disabled btn-small" disabled>Réserver</button>`;

                        if (place.etat_place === 'indisponible') {
                            etatAffiche = `<span class="status-badge state-indisponible">Indisponible</span>`;
                        } else {
                            etatAffiche = `<span class="status-badge state-reservee">Déjà réservée</span>`;
                        }
                    }

                    row.innerHTML = `
                        <td>${place.id}</td>
                        <td>${place.numero_place}</td>
                        <td>${place.type_place}</td>
                        <td>${etatAffiche}</td>
                        <td>${actionHtml}</td>
                    `;

                    placesResultsBody.appendChild(row);
                });

                resultsSection.style.display = 'block';
            })
            .catch(error => {
                console.error(error);
                ajaxFeedback.textContent = 'Une erreur est survenue pendant le chargement.';
                ajaxFeedback.style.display = 'block';
                ajaxFeedback.className = 'ajax-feedback ajax-error';
            });
    });
</script>

<?php if ($flash): ?>
<script>
    alert(<?= json_encode($flash['message']) ?>);
</script>
<?php endif; ?>

<?php require_once "includes/layout_end.php"; ?>