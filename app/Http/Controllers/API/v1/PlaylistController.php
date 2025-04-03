<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Playlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PlaylistController extends BaseController
{
    public function index(Request $request)
    {
        if (!Auth::user()->can('playlist-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this($request)->where('deleted_at', '=', null)
            ->allowedFilters()
            ->relationships('vinyls','vinyls.artists','vinyls.genres','vinyls.categories','vinyls.publishers')
            ->filterOnModel(new Playlist)
            ->startFiltering();
    }
}
