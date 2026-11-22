document.addEventListener('DOMContentLoaded', () => {

    const refreshButton = document.getElementById('refresh-dashboard');
    const errorBox = document.getElementById('dashboard-error');
    const serversBody = document.getElementById('runtime-servers-body');

    /**
     * Protège les valeurs affichées dans le HTML.
     */
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => {
            const entities = {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            };

            return entities[character];
        });
    }

    /**
     * Affiche ou masque le message d'erreur.
     */
    function showError(message) {
        errorBox.textContent = message;
        errorBox.hidden = false;
    }

    function hideError() {
        errorBox.textContent = '';
        errorBox.hidden = true;
    }

    /**
     * Affiche les indicateurs du dashboard.
     */
    function renderDashboard(data) {

        document.getElementById('haproxy-status').textContent =
            data.haproxy ?? 'INCONNU';

        document.getElementById('total-servers').textContent =
            data.configured ?? 0;

        document.getElementById('available-servers').textContent =
            data.available ?? 0;

        document.getElementById('unavailable-servers').textContent =
            data.unavailable ?? 0;

        document.getElementById('backend-name').textContent =
            data.backend ?? '--';

        renderServers(data.servers ?? []);
    }

    /**
     * Affiche la liste des serveurs.
     */
    function renderServers(servers) {

        if (servers.length === 0) {
            serversBody.innerHTML = `
                <tr>
                    <td colspan="6" class="table-message">
                        Aucun serveur trouvé.
                    </td>
                </tr>
            `;
            return;
        }

        serversBody.innerHTML = servers.map(server => {

            const status = String(server.status ?? 'UNKNOWN').toUpperCase();

            const isDisabled = server.disabled === true
                || status === 'MAINT'
                || status === 'MAINTENANCE';

            let statusClass = 'status-unknown';

            if (status === 'UP') {
                statusClass = 'status-up';
            } else if (status === 'DOWN') {
                statusClass = 'status-down';
            } else if (isDisabled) {
                statusClass = 'status-maint';
            }

            const actionButton = isDisabled
                ? `
                    <button
                        class="server-action enable-button"
                        data-action="enable"
                        data-server="${escapeHtml(server.id)}"
                    >
                        Réactiver
                    </button>
                `
                : `
                    <button
                        class="server-action disable-button"
                        data-action="disable"
                        data-server="${escapeHtml(server.id)}"
                    >
                        Désactiver
                    </button>
                `;

            return `
                <tr>
                    <td>
                        <strong>${escapeHtml(server.name)}</strong>
                    </td>

                    <td>${escapeHtml(server.address)}</td>

                    <td>
                        <span class="status-badge ${statusClass}">
                            ${escapeHtml(status)}
                        </span>
                    </td>

                    <td>${escapeHtml(server.requests)}</td>

                    <td>${escapeHtml(server.sessions)}</td>

                    <td>${actionButton}</td>
                </tr>
            `;

        }).join('');
    }

    /**
     * Récupère les données du dashboard.
     */
    async function loadDashboard() {

        hideError();

        refreshButton.disabled = true;
        refreshButton.innerHTML = '<span>↻</span> Chargement...';

        try {

            const result = await API.get('/dashboard');

            renderDashboard(result.data);

        } catch (error) {

            showError(error.message || 'Erreur lors du chargement.');

            serversBody.innerHTML = `
                <tr>
                    <td colspan="6" class="table-message">
                        Impossible de charger les serveurs.
                    </td>
                </tr>
            `;

        } finally {

            refreshButton.disabled = false;
            refreshButton.innerHTML = '<span>↻</span> Actualiser';
        }
    }

    /**
     * Active ou désactive un serveur.
     */
    async function manageServer(serverId, action) {

        hideError();

        const endpoint =
            `/runtime/servers/${encodeURIComponent(serverId)}/${action}`;

        try {

            const result = await API.post(endpoint);

            alert(result.message);

            await loadDashboard();

        } catch (error) {

            showError(error.message || 'Action impossible.');
        }
    }

    /**
     * Gestion des clics sur les boutons du tableau.
     */
    serversBody.addEventListener('click', event => {

        const button = event.target.closest('.server-action');

        if (!button) {
            return;
        }

        const serverId = button.dataset.server;
        const action = button.dataset.action;

        if (!serverId || !action) {
            return;
        }

        const actionLabel = action === 'disable'
            ? 'désactiver'
            : 'réactiver';

        if (!confirm(`Voulez-vous ${actionLabel} ${serverId} ?`)) {
            return;
        }

        manageServer(serverId, action);
    });

    refreshButton.addEventListener('click', loadDashboard);

    // Chargement initial.
    loadDashboard();

});