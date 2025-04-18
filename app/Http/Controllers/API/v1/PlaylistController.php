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
}
