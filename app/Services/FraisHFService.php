<?php

namespace App\Services;
use App\Exceptions\UserException;
use App\Models\Etat;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Session;
use App\Models\FraisHF;
class FraisHFService
{
    public function getListFraisHF($id_frais)
    {
        $liste = FraisHF::query()
            ->where('id_frais', '=', $id_frais)
            ->orderby('date_fraishorsforfait', 'desc')
            ->get();
        return $liste;
    }
    public function saveFraisHF(Frais $frais)
    {
        $frais->save();
    }

    public function getFraisHF($id)
    {
        $frais = Frais::query()->find($id);
        return $frais;
    }
    public function deleteFraisHF($id)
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
    public function getTotalHF($id)
    {
        $total = FraisHF::query()
            ->where('id_frais', '=', $id)
            ->sum('montant_fraishorsforfait');
        return $total;
    }


}
