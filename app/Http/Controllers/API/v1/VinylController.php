<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Vinyl;
use App\Models\VinylCopy;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use strawberrydev\Siftify\Siftify;

class VinylController extends BaseController
{

    /**
     * @param Request $request
     */
    public function index(Request $request)
    {
        $this->verifyPolicies(Vinyl::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new Vinyl)
            ->allowedFilters('release_date','avg_rating', 'title')
            ->relationships('artists','genres','categories','publishers')
            ->withWhereConditions(
                ['deleted_at', null],
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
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
        $this->verifyPolicies(Vinyl::class, 'create');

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
     * Show the form for editing the specified resource.
     */
    public function edit(Vinyl $vinyl)
    {
        $this->verifyPolicies(Vinyl::class, 'view');

        return $this->sendResponse($vinyl->load(['genres', 'artists', 'categories', 'publishers', 'tags']), 'Vinyl retrieved successfully.');
    }

    /**
     * @param $id
     * @param Request $request
     * @return string
     */
    public function show($id, Request $request)
    {
        $this->verifyPolicies(Vinyl::class, 'view', Vinyl::find($id));

        $data = Siftify::for($request)
            ->filterOnModel(new Vinyl)
            ->allowedFilters('release_date','avg_rating')
            ->relationships('genres', 'artists', 'categories', 'publishers', 'tags')
            ->withWhereConditions(
                ['id', $id],
            )
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vinyl $vinyl)
    {
        $this->verifyPolicies(Vinyl::class, 'update', $vinyl);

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
        $this->verifyPolicies(Vinyl::class, 'delete', $vinyl);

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

    public function getRecommended(Request $request) // TODO faire cette méthode car elle ne marche pas
    {
        $this->verifyPolicies(Vinyl::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new Vinyl)
            ->allowedFilters('release_date','avg_rating')
            ->relationships('artists','genres','categories','publishers')
            ->withWhereConditions(
                ['deleted_at', null],
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function popular(Request $request)
    {
        $this->verifyPolicies(Vinyl::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new Vinyl)
            ->relationships('artists','genres','categories','publishers')
            ->orderBy('avg_rating', 'desc')
            ->withWhereConditions(
                ['deleted_at', null],
            )
            ->limit(10)
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }
}
