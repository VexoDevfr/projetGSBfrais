<?php

namespace App\Services;
use Illuminate\Support\Facades\Session;
use App\Models\Frais;
use App\Models\Visiteur;
class FraisService
{
    public function getListFrais($id_visiteur)
    {
        $liste = Frais::query()->where('id_visiteur', '=', $id_visiteur)->get();
        return $liste;
    }

    public function saveFrais(Frais $frais)
    {
        $frais->save();
    }

    public function getFrais($id_frais)
    {
        $frais = Frais::query()->find($id_frais);
        return $frais;
    }

}
