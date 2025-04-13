<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Vinyl;
use App\Models\VinylCopy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use strawberrydev\Siftify\Siftify;

class VinylCopyController extends BaseController
{
    /**
     * Display a listing of available vinyl copies.
     */
    public function available(Request $request)
    {
        $this->verifyPolicies(VinylCopy::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new VinylCopy)
            ->relationships('vinyl', 'vinyl.artists')
            ->allowedFilters('vinyl.title', 'vinyl.album', 'vinyl.catalog_number', 'barcode')
            ->withWhereConditions(
                ["status", "=", "disponible"]
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }
}
