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
    public function saveFraisHF(FraisHF $fraisHF)
    {
        $fraisHF->save();
    }

    public function getFraisHF($idHF)
    {
        $fraisHF = FraisHF::query()->find($idHF);
        return $fraisHF;
    }
    public function deleteFraisHF($idHF)
    {
        $fraisHF = FraisHF::query()->find($idHF);
        $fraisHF->delete();
    }
    public function getTotalHF($id)
    {
        $total = FraisHF::query()
            ->where('id_frais', '=', $id)
            ->sum('montant_fraishorsforfait');
        return $total;
    }


}
