<?php

namespace App\Service;

use Symfony\Component\HttpClient\HttpClient;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ClientExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\RedirectionExceptionInterface;
use Symfony\Contracts\HttpClient\Exception\ServerExceptionInterface;

class TMDApiService
{
    private $client;
    private string $TMDBToken;
    private const BASE_URL = 'https://api.themoviedb.org/3';

    public function __construct()
    {
        // On instancie directement le client HTTP sans injection d'interface
        $this->client = HttpClient::create();

        // On récupère la variable d'environnement depuis $_ENV ou $_SERVER
        $this->TMDBToken = $_ENV['TMDB_TOKEN'] ?? $_SERVER['TMDB_TOKEN'] ?? '';
    }

    /**
     * Recherche un film par son titre.
     *
     * @param string $term Terme de recherche
     * @return array Liste des films trouvés
     */
    public function search(string $term): array
    {
        $response = $this->client->request('GET', self::BASE_URL . '/search/movie', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->TMDBToken,
                'Accept' => 'application/json',
            ],
            'query' => [
                'query' => $term,
                'language' => 'fr-FR', // Résultats en français
            ],
        ]);

        $data = $response->toArray();

        return $data['results'] ?? [];
    }

    /**
     * Découvrir les films populaires / à l'affiche.
     *
     * @return array Liste des films
     */
    public function discover(): array
    {
        $response = $this->client->request('GET', self::BASE_URL . '/discover/movie', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->TMDBToken,
                'Accept' => 'application/json',
            ],
            'query' => [
                'language' => 'fr-FR',
                'sort_by' => 'popularity.desc', // Tri par popularité
                'include_adult' => 'false',
                'include_video' => 'false',
                'page' => 1,
            ],
        ]);

        $data = $response->toArray();

        return $data['results'] ?? [];
    }

    /**
     * Récupère les détails d'un film par son ID TMDB.
     *
     * @param int $id ID du film sur TMDb
     * @return array Détails du film
     */
    public function getById(int $id): array
    {
        $response = $this->client->request('GET', self::BASE_URL . "/movie/{$id}", [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->TMDBToken,
                'Accept' => 'application/json',
            ],
            'query' => [
                'language' => 'fr-FR',
                'append_to_response' => 'credits,videos', // Infos supplémentaires
            ],
        ]);

        // L'API renvoie directement l'objet film (pas dans 'results')
        return $response->toArray();
    }
}