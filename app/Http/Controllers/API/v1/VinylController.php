<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Vinyl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VinylController extends BaseController
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        $this->allowedTo('vinyls-view-any');

        return $this($request)->where('deleted_at', '=', null)
            ->allowedFilters('release_date','avg_rating')
            ->relationships('artists','genres','categories','publishers')
            ->activateFiltering(new Vinyl());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->allowedTo('vinyls-create');

        DB::beginTransaction();
        try {
            // Création du vinyl
            $vinyl = Vinyl::create($request->only((new Vinyl())->getFillable()));

            // Association des relations many-to-many si elles sont fournies
            if ($request->has('genres')) {
                $vinyl->genres()->sync($request->genres);
            }

            if ($request->has('artists')) {
                $vinyl->artists()->sync($request->artists);
            }

            if ($request->has('categories')) {
                $vinyl->categories()->sync($request->categories);
            }

            if ($request->has('publishers')) {
                $vinyl->publishers()->sync($request->publishers);
            }

            // Ajout des tags si fournis (en utilisant le trait HasTags)
            if ($request->has('tags')) {
                $vinyl->syncTags($request->tags);
            }

            DB::commit();

            return $this->sendResponse(
                $vinyl->fresh(['genres', 'artists', 'categories', 'publishers', 'tags']),
                'Vinyl created successfully.'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while creating the vinyl.', $e->getMessage(), 500);
        }
    }


    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function show($id, Request $request)
    {
        $this->allowedTo('vinyls-read');

        return $this($request)->where('id', '=', $id)
            ->relationships('genres', 'artists', 'categories', 'publishers', 'tags')
            ->activateFiltering(new Vinyl());
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vinyl $vinyl)
    {
        $this->allowedTo('vinyls-edit');

        return $this->sendResponse($vinyl->load(['genres', 'artists', 'categories', 'publishers', 'tags']), 'Vinyl retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vinyl $vinyl)
    {
        $this->allowedTo('vinyls-update');

        DB::beginTransaction();

        try {
            // Validation des données
            $validatedData = $request->validate([
                'catalog_number' => 'sometimes|string|max:255',
                'title' => 'sometimes|string|max:255',
                'album' => 'sometimes|string|max:255',
                'description' => 'sometimes|string|nullable',
                'release_date' => 'sometimes|date|nullable',
                'edition' => 'sometimes|string|max:255|nullable',
                'format' => 'sometimes|string|max:255|nullable',
                'duration_minutes' => 'sometimes|integer|nullable',
                'dimensions' => 'sometimes|string|max:255|nullable',
                'weight' => 'sometimes|numeric|nullable',
                'cover_condition' => 'sometimes|string|max:255|nullable',
                'track_list' => 'sometimes|string|nullable',
                'is_active' => 'sometimes|boolean',
                'genres' => 'sometimes|array',
                'genres.*' => 'exists:genres,id',
                'artists' => 'sometimes|array',
                'artists.*' => 'exists:artists,id',
                'categories' => 'sometimes|array',
                'categories.*' => 'exists:categories,id',
                'publishers' => 'sometimes|array',
                'publishers.*' => 'exists:publishers,id',
                'tags' => 'sometimes|array',
                'tags.*' => 'string'
            ]);

            // Mise à jour du vinyl
            $vinyl->update($request->only($vinyl->getFillable()));

            // Mise à jour des relations many-to-many si elles sont fournies
            if ($request->has('genres')) {
                $vinyl->genres()->sync($request->genres);
            }

            if ($request->has('artists')) {
                $vinyl->artists()->sync($request->artists);
            }

            if ($request->has('categories')) {
                $vinyl->categories()->sync($request->categories);
            }

            if ($request->has('publishers')) {
                $vinyl->publishers()->sync($request->publishers);
            }

            // Mise à jour des tags si fournis (en utilisant le trait HasTags)
            if ($request->has('tags')) {
                $vinyl->syncTags($request->tags);
            }

            DB::commit();

            return $this->sendResponse(
                $vinyl->fresh(['genres', 'artists', 'categories', 'publishers', 'tags']),
                'Vinyl updated successfully.'
            );

        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while updating the vinyl.', $e->getMessage(), 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vinyl $vinyl)
    {
        if (!Auth::user()->can('vinyls-delete')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }
        DB::beginTransaction();
        try {
            $vinyl->update(['deleted_at' => now()]);
            DB::commit();
            return $this->sendResponse(null, 'Vinyl deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while deleting the vinyl.', $e->getMessage(), 500);
        }
    }

    public function getRecommended(Request $request)
    {
        $this->allowedTo('vinyls-view-any');

        // Nombre de vinyles à recommander
        $limit = $request->input('limit', 10);

        // Vérifiez si l'utilisateur est authentifié
        $user = Auth::user();

        // Initialisez la collection de vinyles recommandés
        $recommendedVinyls = collect();

        // Si l'utilisateur est authentifié, essayez de personnaliser les recommandations
        if ($user) {
            // Obtenir les genres préférés
            $preferredGenres = $this->getUserPreferredGenres($user->id);

            // Obtenir les artistes préférés
            $preferredArtists = $this->getUserPreferredArtists($user->id);

            // Si l'utilisateur a des préférences, utilisez-les
            if (!empty($preferredGenres) || !empty($preferredArtists)) {

                $query = Vinyl::where('is_active', true);

                // Important: utilisez whereHas ou orWhereHas selon la logique souhaitée
                if (!empty($preferredGenres)) {
                    $query->where(function($q) use ($preferredGenres) {
                        $q->whereHas('genres', function($query) use ($preferredGenres) {
                            $query->whereIn('genres.id', $preferredGenres);
                        });
                    });
                }

                if (!empty($preferredArtists)) {
                    $query->orWhere(function($q) use ($preferredArtists) {
                        $q->whereHas('artists', function($query) use ($preferredArtists) {
                            $query->whereIn('artists.id', $preferredArtists);
                        });
                    });
                }

                $recommendedVinyls = $query->orderBy('avg_rating', 'desc')
                    ->take($limit)
                    ->get();
            }
        }

        // Si aucune recommandation personnalisée, utilisez la stratégie de base
        if ($recommendedVinyls->isEmpty()) {

            // Ajoutez un mélange aléatoire pour varier les recommandations
            $recommendedVinyls = Vinyl::where('is_active', true)
                ->where('avg_rating', '>', 0)
                ->orderBy('avg_rating', 'desc')
                // Ajouter un peu de randomisation pour éviter des résultats identiques
                ->inRandomOrder()
                ->take($limit)
                ->get();

            // Si toujours aucun résultat, renvoyer les vinyles les plus récents
            if ($recommendedVinyls->isEmpty()) {

                $recommendedVinyls = Vinyl::where('is_active', true)
                    ->orderBy('created_at', 'desc')
                    ->take($limit)
                    ->get();
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $recommendedVinyls
        ]);
    }

    /**
     * Get user's preferred genres based on their reviews and loan history.
     */
    private function getUserPreferredGenres($userId)
    {
        // Trouver les genres des vinyles que l'utilisateur a bien notés
        $genresFromReviews = DB::table('reviews')
            ->join('vinyls', 'reviews.vinyl_id', '=', 'vinyls.id')
            ->join('vinyl_genres', 'vinyls.id', '=', 'vinyl_genres.vinyl_id')
            ->where('reviews.user_id', $userId)
            ->where('reviews.rating', '>=', 4) // Vinyles bien notés (4 ou 5 étoiles)
            ->groupBy('vinyl_genres.genre_id')
            ->select('vinyl_genres.genre_id', DB::raw('COUNT(*) as count'))
            ->orderBy('count', 'desc')
            ->pluck('genre_id')
            ->toArray();

        // Ajoutez une vérification SQL pour déboguer
        $sql = DB::table('reviews')
            ->join('vinyls', 'reviews.vinyl_id', '=', 'vinyls.id')
            ->join('vinyl_genres', 'vinyls.id', '=', 'vinyl_genres.vinyl_id')
            ->where('reviews.user_id', $userId)
            ->where('reviews.rating', '>=', 4)
            ->toSql();

        // Le reste du code reste identique...

        return array_unique(array_merge($genresFromReviews, [])); // Simplifier pour le débogage
    }
    private function getUserPreferredArtists($userId)
    {
        // Similaire au code pour les genres, mais avec les artistes
        $artistsFromReviews = DB::table('reviews')
            ->join('vinyl_artists', 'reviews.vinyl_id', '=', 'vinyl_artists.vinyl_id')
            ->where('reviews.user_id', $userId)
            ->where('reviews.rating', '>=', 4)
            ->groupBy('vinyl_artists.artist_id')
            ->select('vinyl_artists.artist_id', DB::raw('COUNT(*) as count'))
            ->orderBy('count', 'desc')
            ->pluck('artist_id')
            ->toArray();

        $artistsFromLoans = DB::table('loans')
            ->join('vinyl_copies', 'loans.copy_id', '=', 'vinyl_copies.id')
            ->join('vinyl_artists', 'vinyl_copies.vinyl_id', '=', 'vinyl_artists.vinyl_id')
            ->where('loans.user_id', $userId)
            ->groupBy('vinyl_artists.artist_id')
            ->select('vinyl_artists.artist_id', DB::raw('COUNT(*) as count'))
            ->orderBy('count', 'desc')
            ->pluck('artist_id')
            ->toArray();

        return array_unique(array_merge($artistsFromReviews, $artistsFromLoans));
    }
}
