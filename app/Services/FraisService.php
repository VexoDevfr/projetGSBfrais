<?php

namespace App\Services;
use app\Exceptions\UserException;
use App\Models\Etat;
use Illuminate\Database\QueryException;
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

    public function getFrais($id)
    {
        $frais = Frais::query()->find($id);
        return $frais;
    }

    public function getListEtats()
    {
        try {
            $liste = Etat::query()->select()->orderBy('id_etat')->get();
        } catch (QueryException $exception) {
            $userMessage = "Impossible d'accéder à la base de données.";
            throw new UserException($userMessage, $exception->getMessage(), $exception->getCode());
        }
        return $liste;
    }

}
