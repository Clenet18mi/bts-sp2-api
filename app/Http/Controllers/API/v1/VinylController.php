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
        if (!Auth::user()->can('vinyls-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this->filter(
            $request,
            new Vinyl(),
            // Whitelisted columns for filtering
            []
        );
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
    public function store(Request $request)
    {
        //
    }


    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function show($id, Request $request)
    {
        if (!Auth::user()->can('vinyls-read')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        // force merge to only get the current agent.
        $request->merge(['id' => $id]);


        return $this->filter(
            $request,
            new Vinyl(),
            ['id'],
            ['genres','artists','categories','publishers','tags']
        );


//        return $this->filter(
//            $request,
//            new Vinyl(),
//            // Whitelisted columns for filtering
//            []
//        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vinyl $vinyl)
    {
        if (!Auth::user()->can('vinyls-edit')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this->sendResponse($vinyl->load(['genres', 'artists', 'categories', 'publishers', 'tags']), 'Vinyl retrieved successfully.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vinyl $vinyl)
    {
        if (!Auth::user()->can('vinyls-update')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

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
            $vinyl->genres()->detach();
            $vinyl->artists()->detach();
            $vinyl->categories()->detach();
            $vinyl->publishers()->detach();

            if (method_exists($vinyl, 'detachTags')) {
                $vinyl->detachTags();
            }

            $vinyl->delete();

            DB::commit();
            return $this->sendResponse(null, 'Vinyl deleted successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while deleting the vinyl.', $e->getMessage(), 500);
        }
    }
}
