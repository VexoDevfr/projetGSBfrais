<?php

namespace App\Http\Controllers;

use App\Models\Frais;
use App\Services\FraisService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Session;

class FraisController extends Controller
{
    public function listFrais(){
        try {
            $id_visiteur=Session::get('id_visiteur');
            $service = new FraisService();
            $frais = $service->getListfrais($id_visiteur);
            return view('listFrais', compact('frais'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }

    public function addFrais()
    {
        try {
            $frais = new Frais();
            $frais->anneemois=date("Y-m");
            $service = new FraisService();
            $etats = $service->getListEtats();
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
            } else {
                $frais = new Frais();
            }
            $frais->id_visiteur = session('id_visiteur');
            $frais->anneemois = $request->input('mois');
            $frais->nbjustificatifs = $request->input('nbjustif');
            $frais->montantvalide = $request->input('valide');
            $frais->id_etat = $request->input('etat');
            $frais->datemodification = date('Y-m-d');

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
            return view('formFrais', compact('frais', 'etats'));
        } catch (Exception $exception) {
            return view('error', compact('exception'));
        }
    }
}
