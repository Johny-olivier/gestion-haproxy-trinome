<?php

namespace App\Controllers;

use App\Core\Response;

require_once __DIR__ . '/../Services/HAProxyRuntime.php';

class DashboardController
{
    private \HAProxyRuntime $runtime;

    public function __construct()
    {
        $this->runtime = new \HAProxyRuntime();
    }

    /**
     * Retourne les données générales du dashboard.
     */
    public function index(): Response
    {
        try {
            $dashboard = $this->runtime->getDashboard();

            return Response::json(
                $dashboard,
                200,
                'Données du dashboard récupérées.'
            );

        } catch (\Throwable $e) {
            error_log('Dashboard : ' . $e->getMessage());

            return Response::json(
                null,
                500,
                'Impossible de récupérer les données du dashboard.'
            );
        }
    }

    /**
     * Retourne les statistiques des serveurs du backend.
     */
    public function runtimeServers(): Response
    {
        try {
            $servers = $this->runtime->getServers();

            return Response::json(
                $servers,
                200,
                'Statistiques des serveurs récupérées.'
            );

        } catch (\Throwable $e) {
            error_log('Runtime serveurs : ' . $e->getMessage());

            return Response::json(
                null,
                500,
                'Impossible de récupérer les statistiques des serveurs.'
            );
        }
    }

    /**
     * Désactive un serveur.
     */
    public function disableServer(string $id): Response
    {
        try {
            $result = $this->runtime->disableServer($id);

            if (!$result) {
                return Response::json(
                    null,
                    500,
                    'La désactivation du serveur a échoué.'
                );
            }

            return Response::json(
                ['id' => $id],
                200,
                'Serveur désactivé avec succès.'
            );

        } catch (\InvalidArgumentException $e) {
            return Response::json(
                null,
                400,
                'Identifiant de serveur invalide.'
            );

        } catch (\Throwable $e) {
            error_log('Désactivation serveur : ' . $e->getMessage());

            return Response::json(
                null,
                500,
                'Impossible de désactiver le serveur.'
            );
        }
    }

    /**
     * Réactive un serveur.
     */
    public function enableServer(string $id): Response
    {
        try {
            $result = $this->runtime->enableServer($id);

            if (!$result) {
                return Response::json(
                    null,
                    500,
                    'La réactivation du serveur a échoué.'
                );
            }

            return Response::json(
                ['id' => $id],
                200,
                'Serveur réactivé avec succès.'
            );

        } catch (\InvalidArgumentException $e) {
            return Response::json(
                null,
                400,
                'Identifiant de serveur invalide.'
            );

        } catch (\Throwable $e) {
            error_log('Réactivation serveur : ' . $e->getMessage());

            return Response::json(
                null,
                500,
                'Impossible de réactiver le serveur.'
            );
        }
    }
}