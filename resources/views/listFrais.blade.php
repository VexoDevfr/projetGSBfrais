@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des frais</h1>
    </div>
    <h1>Liste des frais</h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Mois</th>
            <th>Titre</th>
            <th>Modification</th>
            <th>Montant saisi</th>
            <th>Nb justificatifs</th>
            <th>Montant validé</th>
            <th>Etat</th>
        </tr>
        </thead>
        @foreach($frais as $fr)
            <tr>
                <td>{{$fr->anneemois}}</td>
                <td>{{$fr->titre}}</td>
                <td>{{$fr->datemodification}}</td>
                <td></td>
                <td>{{$fr->nbjustificatifs}}</td>
                <td>{{$fr->montantvalide}}</td>
                <td>{{$fr->lib_etat}}</td>
                <td><a href="{{ url('/editerFrais/'.$fr->id_frais) }}">Afficher</a></td>

            </tr>
        @endforeach
    </table>
@endsection
