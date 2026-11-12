<?php

namespace App\Http\Controllers;

use App\Models\Visiteur;
use App\Services\VisiteurService;
use Illuminate\Http\Request;

class VisiteurController extends Controller
{

    public function listEmployes(){
        $service = new VisiteurService();
        $employes = $service->getListEmployes();
        return view('listEmployes', compact('employes'));
    }

    public function addEmploye()
    {
        $employe = new Visiteur();
        return view('formLogin', compact('employe'));
    }

    public function validEmploye(Request $request)
    {
        $employe = new Visiteur();
        $employe->civilite = $request->input('civi');
        $employe->prenom = $request->input('prenom');
        $employe->nom = $request->input('nom');
        $employe->pwd = password_hash($request->input('pwd'), PASSWORD_DEFAULT);
        $employe->profil = $request->input('profil');
        $employe->interet = $request->input('interet');
        $employe->message = $request->input('msg');

        $service = new VisiteurService();
        $service-> saveEmploye($employe);

        return view('home');
    }

    public function editEmploye($id)
    {
        $service = new VisiteurService();
        $employe = $service ->getEmploye($id);
        return view('formLogin', compact('employe'));
    }
    public function auth(Request $request)
    {
        $login = $request ->input("login");
        $pwd = $request ->input("pwd");

        $service = new VisiteurService();
        if ($service->signIn($login, $pwd)) {
            return redirect(url('/'));
        } else {
            $erreur = "Identifiant ou mot de passe incorrect";
            return view('/formLogin', compact('erreur'));
        }
    }


    public function login()
    {
        return view('formLogin');
    }

    public function logout()
    {
        $service = new VisiteurService();
        $service->signOut();
        return redirect(url('/'));
    }

}
