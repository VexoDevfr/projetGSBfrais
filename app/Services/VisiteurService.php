<?php

namespace App\Services;
use Illuminate\Support\Facades\Session;
use App\Models\Visiteur;
class VisiteurService
{
    public function getListEmployes()
    {
        $liste = Visiteur::query()->select()->orderBy('nom')->get();
        return $liste;
    }

    public function saveEmploye(Visiteur $employe)
    {
        $employe->save();
    }

    public function getEmploye($id)
    {
        $employe = Visiteur::query()->find($id);
        return $employe;
    }

    public function signIn($login, $pwd)
    {
        $visiteur = Visiteur::query()->where('login_visiteur', '=', $login)->first();

        if ($visiteur && $visiteur->pwd_visiteur == $pwd) {
            Session::put('id_visiteur', $visiteur->id_visiteur);
            return true;
        }
        return false;
    }

    public function signOut()
    {
        Session::remove('id_visiteur');
    }
}
