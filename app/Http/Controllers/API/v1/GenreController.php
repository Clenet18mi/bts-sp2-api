<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use strawberrydev\Siftify\Siftify;

class GenreController extends BaseController
{
    public function index(Request $request)
    {
        $this->verifyPolicies(Genre::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new Genre)
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }
}
