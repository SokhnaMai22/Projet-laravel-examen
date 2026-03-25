<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCoursRequest;
use App\Http\Requests\UpdateCoursRequest;
use App\Http\Resources\CoursResource;
use App\Models\Cours;

class CoursController extends Controller
{
    public function index()
    {
        $query = Cours::query();

        // Filtre par professeur
        if (request('professeur')) {
            $query->where('professeur', 'like', '%'.request('professeur').'%');
        }

        $cours = $query->paginate(request('per_page', 10));
        return CoursResource::collection($cours);
    }

    public function store(StoreCoursRequest $request)
    {
        $cours = Cours::create($request->validated());
        return new CoursResource($cours);
    }

    public function show($id)
    {
        $cours = Cours::find($id);

        if (!$cours) {
            return response()->json(['message' => 'Cours non trouvé'], 404);
        }

        if (request('include') === 'etudiants') {
            $cours->load('etudiants');
        }

        return new CoursResource($cours);
    }

    public function update(UpdateCoursRequest $request, $id)
    {
        $cours = Cours::find($id);

        if (!$cours) {
            return response()->json(['message' => 'Cours non trouvé'], 404);
        }

        $cours->update($request->validated());
        return new CoursResource($cours);
    }

    public function destroy($id)
    {
        $cours = Cours::find($id);

        if (!$cours) {
            return response()->json(['message' => 'Cours non trouvé'], 404);
        }

        $cours->delete();
        return response()->json(null, 204);
    }
}