<?php

namespace App\Controller;

use Psr\Log\LoggerInterface;
use App\Service\TMDApiService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class MovieController extends AbstractController
{
    private const TMDB_IMAGE_PREFIX = 'https://image.tmdb.org/t/p/w500';

    /**
     * Page d'accueil - Affiche les films découverts (discover)
     */
    #[Route('/movie', name: 'app_tmdb')]
    public function index(TMDApiService $tmdbService): Response
    {
        $discoverMovies = $tmdbService->discover();

        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'discover_movies' => $discoverMovies,
            'tmdb_url_image_prefix' => $_ENV['TMDB_URL_IMAGE_PREFIX'] ?? $_SERVER['TMDB_URL_IMAGE_PREFIX'] ?? self::TMDB_IMAGE_PREFIX,
        ]);
    }

    /**
     * Recherche de films par nom
     */
    #[Route('/movie/search', name: 'app_tmdb_search', methods: ['GET'])]
    public function search(TMDApiService $tmdbService, Request $request): Response
    {
        $movieName = trim((string) $request->query->get('movie_name', ''));
        $search = $movieName !== '' ? $tmdbService->search($movieName) : [];

        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'search_results' => $search,
            'tmdb_url_image_prefix' => $_ENV['TMDB_URL_IMAGE_PREFIX'] ?? $_SERVER['TMDB_URL_IMAGE_PREFIX'] ?? self::TMDB_IMAGE_PREFIX,
        ]);
    }

    /**
     * Détail d'un film par son ID
     */
    #[Route('/movie/searchid/{id}', name: 'app_tmdb_searchid', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function searchById(TMDApiService $tmdbService, int $id): Response
    {
        $movie = $tmdbService->getById($id);

        return $this->render('movie/index.html.twig', [
            'controller_name' => 'MovieController',
            'search_results_id' => !empty($movie) ? [$movie] : [],
            'tmdb_url_image_prefix' => $_ENV['TMDB_URL_IMAGE_PREFIX'] ?? $_SERVER['TMDB_URL_IMAGE_PREFIX'] ?? self::TMDB_IMAGE_PREFIX,
        ]);
    }
}