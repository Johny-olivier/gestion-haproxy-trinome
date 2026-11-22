<?php

$pageTitle = 'Dashboard';
$pageDescription = 'Vue d’ensemble de votre infrastructure HAProxy.';
$currentPage = 'dashboard';

ob_start();

?>

<section class="page-header">
    <div>
        <h2 class="page-title">Vue d'ensemble</h2>
        <p class="page-description">
            Surveillez votre service HAProxy et vos serveurs.
        </p>
    </div>

    <button id="refresh-dashboard" class="btn-refresh" type="button">
        <span>↻</span> Actualiser
    </button>
</section>

<!-- Message d'erreur -->
<div id="dashboard-error" class="dashboard-alert" hidden></div>

<!-- Indicateurs -->
<section class="dashboard-cards">

    <article class="dashboard-card">
        <div class="card-label">Service HAProxy</div>
        <div id="haproxy-status" class="card-value">
            Chargement...
        </div>
        <div class="card-description">
            État du service
        </div>
    </article>

    <article class="dashboard-card">
        <div class="card-label">Serveurs configurés</div>
        <div id="total-servers" class="card-value">--</div>
        <div class="card-description">
            Serveurs du backend
        </div>
    </article>

    <article class="dashboard-card">
        <div class="card-label">Serveurs disponibles</div>
        <div id="available-servers" class="card-value">--</div>
        <div class="card-description">
            Serveurs opérationnels
        </div>
    </article>

    <article class="dashboard-card">
        <div class="card-label">Serveurs indisponibles</div>
        <div id="unavailable-servers" class="card-value">--</div>
        <div class="card-description">
            Serveurs non opérationnels
        </div>
    </article>

</section>

<!-- Tableau des serveurs -->
<section class="dashboard-panel">

    <div class="panel-header">
        <div>
            <h2>État des serveurs</h2>
            <p>Backend : <strong id="backend-name">--</strong></p>
        </div>
    </div>

    <div class="table-wrapper">

        <table class="servers-table">

            <thead>
                <tr>
                    <th>Serveur</th>
                    <th>Adresse</th>
                    <th>Statut</th>
                    <th>Requêtes</th>
                    <th>Sessions actives</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="runtime-servers-body">
                <tr>
                    <td colspan="6" class="table-message">
                        Chargement des serveurs...
                    </td>
                </tr>
            </tbody>

        </table>

    </div>

</section>

<?php

$content = ob_get_clean();

require __DIR__ . '/layouts/main.php';