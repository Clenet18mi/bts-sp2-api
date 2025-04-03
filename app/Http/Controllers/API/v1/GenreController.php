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
        $this->allowedTo('genres-view-any');

        return $this($request)
        ->filterOnModel(new Genre)
        ->startFiltering();
    }
}
