<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CoursResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'             => $this->id,
            'libelle'        => $this->libelle,
            'professeur'     => $this->professeur,
            'volume_horaire' => $this->volume_horaire,
            'created_at'     => $this->created_at,
            'etudiants'      => EtudiantResource::collection(
                                    $this->whenLoaded('etudiants')
                                ),
        ];
    }
}