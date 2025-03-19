<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class GenreController extends BaseController
{
    public function index(Request $request)
    {
        if (!Auth::user()->can('genres-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this->filter(
            $request,
            new Genre(),
            // Whitelisted columns for filtering
            []
        );
    }
}
