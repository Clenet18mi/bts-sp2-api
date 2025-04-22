<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Playlist;
use App\Models\PlaylistVinyl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use strawberrydev\Siftify\Siftify;

class PlaylistController extends BaseController
{
    public function index(Request $request)
    {
        $this->verifyPolicies(Playlist::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new Playlist)
            ->allowedFilters('release_date','avg_rating')
            ->relationships('vinyls','vinyls.artists','vinyls.genres','vinyls.categories','vinyls.publishers')
            ->withWhereConditions(
                ['deleted_at', null],
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function show(Request $request)
    {
        $this->verifyPolicies(Playlist::class, 'view');
        $id = Auth::user()->id;

        $data = Siftify::for($request)
            ->filterOnModel(new Playlist)
            ->allowedFilters()
            ->relationships('vinyls','vinyls.artists','vinyls.genres','vinyls.categories','vinyls.publishers')
            ->withWhereConditions(
                ['user_id', $id]
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function manageWishlist(Request $request, $id)
    {
        $this->verifyPolicies(Playlist::class, 'create');

        // Rechercher la playlist wishlist de l'utilisateur
        $playlist = Siftify::for($request)
            ->filterOnModel(new Playlist)
            ->relationships('vinyls')
            ->withWhereConditions(
                ['user_id', Auth::user()->id]
            )
            ->get()
            ->toArray(); // Obtenir la première playlist wishlist

        // Vérifier si le vinyle est déjà dans la wishlist
        $existingEntry = PlaylistVinyl::where('playlist_id', $playlist['data'][0]['id'])
            ->where('vinyl_id', $id)
            ->first();

        if ($existingEntry) {
            // Si le vinyle existe déjà, le supprimer (toggle)
            $existingEntry->delete();
            return $this->sendResponse([], 'Vinyle retiré des favoris avec succès.');
        } else {
            // Sinon, ajouter le vinyle à la wishlist
            PlaylistVinyl::create([
                'playlist_id' => $playlist['data'][0]['id'],
                'vinyl_id' => $id
            ]);
            return $this->sendResponse([], 'Vinyle ajouté aux favoris avec succès.');
        }
    }
}
