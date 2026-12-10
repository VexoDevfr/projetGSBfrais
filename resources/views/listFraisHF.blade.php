@extends('layouts.master')

@section('content')
    <div class="container">
        <h1>Liste des frais Hors Forfait</h1>
    </div>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th>Montant</th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        @foreach($listeHF as $lis)
            <tr>
                <td>{{$lis->date_fraishorsforfait}}</td>
                <td>{{$lis->lib_fraishorsforfait}}</td>
                <td>{{$lis->montant_fraishorsforfait}}</td>
                <td><i class="bi bi-pencil" href=""></i></td>
                <td><i class="bi bi-trash" href=""></i></td>
                <td><a href="{{ url('/editerFrais/'.$fr->id_frais) }}">Afficher</a></td>
            </tr>
        @endforeach
    </table>
@endsection
