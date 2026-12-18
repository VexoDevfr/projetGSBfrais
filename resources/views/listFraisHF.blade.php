@extends('layouts.master')

@section('content')
    <h1>Frais Hors forfait de la fiche : {{ $frais->anneemois }} / {{ $frais->titre }}</h1>
    <table class="table table-bordered table-striped">
        <thead>
        <tr>
            <th>Date</th>
            <th>Libellé</th>
            <th class="text-end">Montant</th>
            <th></th>
            <th></th>
        </tr>
        </thead>
        @foreach($listeHF as $fraisHF)
            <tr>
                <td>{{ $fraisHF->date_fraishorsforfait }}</td>
                <td>{{ $fraisHF->lib_fraishorsforfait }}</td>
                <td class="text-end">{{ number_format($fraisHF->montant_fraishorsforfait, 2, '.', '') }}</td>
                <td><a href="{{ route('editFraisHF', $fraisHF->id_fraishorsforfait) }}"><i class="bi bi-pencil"></i></a></td>
                <td><a href="{{ route('removeFraisHF', $fraisHF->id_fraishorsforfait) }}" class="text-danger" onclick="return confirm('Supprimer ce frais Hors forfait ?')"><i class="bi bi-trash"></i></a></td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" class="text-end"><strong>Montant total</strong></td>
            <td class="text-end"><strong>{{ number_format($totalHF, 2, '.', '') }}</strong></td>
            <td></td>
            <td></td>
        </tr>
    </table>
    <a href="{{ route('addFraisHF', $frais->id_frais) }}" class="btn btn-info">Ajouter</a>
    <a href="{{ url('/editerFrais/'.$frais->id_frais) }}" class="btn btn-secondary">Retour</a>
@endsection
