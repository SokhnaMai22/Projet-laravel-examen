<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEtudiantRequest;
use App\Http\Requests\UpdateEtudiantRequest;
use App\Http\Resources\EtudiantResource;
use App\Models\Etudiant;

class EtudiantController extends Controller
{
    public function index()
    {
        $query = Etudiant::query();
        if (request('q')) {
            $q = request('q');
            $query->where(function($query) use ($q) {
                $query->where('prenom', 'like', "%$q%")
                      ->orWhere('nom', 'like', "%$q%")
                      ->orWhere('email', 'like', "%$q%");
            });
        }
        $etudiants = $query->paginate(request('per_page', 10));
        return EtudiantResource::collection($etudiants);
    }

    public function store(StoreEtudiantRequest $request)
    {
        $etudiant = Etudiant::create($request->validated());
        return new EtudiantResource($etudiant);
    }

    public function show($id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        if (request('include') === 'cours') {
            $etudiant->load('cours');
        }
        return new EtudiantResource($etudiant);
    }

    public function update(UpdateEtudiantRequest $request, $id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        $etudiant->update($request->validated());
        return new EtudiantResource($etudiant);
    }

    public function destroy($id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        $etudiant->delete();
        return response()->json(null, 204);
    }

    public function attach($id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        request()->validate(['cours' => 'required|array']);
        $etudiant->cours()->attach(request('cours'));
        return response()->json(['message' => 'Cours ajoutes avec succes']);
    }

    public function detach($id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        request()->validate(['cours' => 'required|array']);
        $etudiant->cours()->detach(request('cours'));
        return response()->json(['message' => 'Cours retires avec succes']);
    }

    public function sync($id)
    {
        $etudiant = Etudiant::find($id);
        if (!$etudiant) {
            return response()->json(['message' => 'Etudiant non trouve'], 404);
        }
        request()->validate(['cours' => 'required|array']);
        $etudiant->cours()->sync(request('cours'));
        return response()->json(['message' => 'Cours synchronises avec succes']);
    }
}