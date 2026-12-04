<?php

namespace App\Http\Controllers;

use App\Models\Etat;
use App\Models\FraisHF;
use App\Services\FraisHFService;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Session;

class FraisHFController extends Controller
{
    public function listFraisHF($id_frais){
        try {
            $id_visiteur=Session::get('id_visiteur');
            $service = new FraisService();
            $frais = $service->getListfrais($id_visiteur);
            $service = new FraisHFService();
            $fraisHF = $service->getListfraisHF($id_frais);
            return view('listFrais', compact('frais', 'fraisHF'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function addFrais()
    {
        try {
            $frais = new Frais();
            $frais->anneemois=date("Y-m");
            $etats = [new Etat()];
            $etats[0]->lib_etat="Création en cours";
            return view('formFrais', compact('frais', 'etats'));
        }  catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function validFrais(Request $request)
    {
        try {
            $id = $request->input('id');
            if ($id) {
                $service = new FraisService();
                $frais = $service->getFrais($id);
                $frais->id_etat = $request->input('etat');
            } else {
                $frais = new Frais();
                $frais->id_etat=2;
            }
            $frais->id_visiteur = session('id_visiteur');
            $frais->anneemois = $request->input('mois');
            $frais->nbjustificatifs = $request->input('nbjustif');
            $frais->montantvalide = $request->input('valide');
            $frais->datemodification = date('Y-m-d');
            $frais->titre = $request->input('titre');

            $service = new FraisService();
            $service->saveFrais($frais);

            return redirect(url('listerFrais'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }

    }

    public function editFrais($id)
    {
        try {
            $service = new FraisService();
            $frais = $service->getFrais($id);
            $etats = $service->getListEtats();
            $erreur = Session::get('erreur');
            Session::remove('erreur');
            return view('formFrais', compact('frais', 'etats', 'erreur'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function removeFrais($id)
    {
        try {
            $service= new FraisService();
            $service->deleteFrais($id);
            return redirect(url('listerFrais'));
        } catch (Exception $exception) {
            if($exception->getCode() == 23000){
                Session::put('erreur', $exception->getUserMessage());
                return redirect(url('/editerFrais/' . $id));
            } else {
                return view('error', compact('exception'));
            }
        }
    }
}
