<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use strawberrydev\Siftify\Siftify;

class PlaylistController extends BaseController
{
    public function index(Request $request)
    {
        if (!Auth::user()->can('playlist-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return Siftify::for($request)
            ->filterOnModel(new Playlist)
            ->allowedFilters('release_date','avg_rating')
            ->relationships('vinyls','vinyls.artists','vinyls.genres','vinyls.categories','vinyls.publishers')
            ->withWhereConditions(
                ['deleted_at', null],
            )
            ->paginate()
            ->get()->toJson();
    }
}
