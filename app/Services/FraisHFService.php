<?php

namespace App\Services;
use App\Exceptions\UserException;
use App\Models\Etat;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use App\Models\FraisHF;
use App\Models\Visiteur;
class FraisHFService
{
    public function getListFraisHF($id_frais)
    {
        $liste = FraisHF::query()
            ->select('fraishorsforfait.*', 'frais.id_frais')
            ->join( 'etat', 'etat.id_etat', '=', 'frais.id_etat')
            ->where('id_visiteur', '=', $id_frais)
            ->get();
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
    public function deleteFrais($id)
    {
        try {
            $frais = Frais::query()->find($id);
            if ($frais) {
                $frais->delete();
            }
        } catch (QueryException $exception) {
            if ($exception->getCode() == 23000) {
                $userMessage = "Impossible de supprimer une fiche avec des frais saisis";
            } else {
                $userMessage = "Erreur de suppression dans la base de données";
            }
            throw new UserException(
                $userMessage,
                $exception->getMessage(),
                $exception->getCode()
            );
        }
    }
}
