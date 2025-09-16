@extends('layouts.app')

@section('content')
<div class="container">

    <h3 class="mb-4 text-center text-uppercase">Modifier l'historique du personnel</h3>

    <form action="{{ route('personnels.updateHistorique', $personnel->id) }}" method="POST">
        @csrf
        @method('PUT')

        @php
        $accordeonsHist = [
            ['title'=>'UNITÉS','list'=>$unitesList,'type'=>'unites'],
            ['title'=>'STAGES & FORMATIONS','list'=>$stagesList,'type'=>'stages'],
            ['title'=>'RÉCOMPENSES & DÉCORATIONS','list'=>$recompList,'type'=>'recompenses'],
            ['title'=>'PUNITIONS','list'=>$punitionsList,'type'=>'punitions'],
            ['title'=>'NOTATIONS ANNUELLES','list'=>$notationsList,'type'=>'notations'],
            ['title'=>'AVERTISSEMENTS','list'=>$avertList,'type'=>'avertissements']
        ];
        @endphp

        @foreach($accordeonsHist as $acc)
            <div x-data="{ open: false }" class="mb-2">
                <button @click="open = !open"
                        class="btn w-100 text-uppercase mb-1 fw-bold btn-outline-warning"
                        style="font-size:1.2rem;">
                    {{ $acc['title'] }}
                </button>
                <div x-show="open" x-cloak class="p-2 border rounded bg-light text-uppercase">

                    {{-- UNITÉS --}}
                    @if($acc['type']=='unites')
                        @include('personnels.partials.unitesEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='stages')
                        @include('personnels.partials.stagesEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='recompenses')
                        @include('personnels.partials.recompensesEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='punitions')
                        @include('personnels.partials.punitionsEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='notations')
                        @include('personnels.partials.notationsEdit', ['list'=>$acc['list']])
                    @elseif($acc['type']=='avertissements')
                        @include('personnels.partials.avertissementsEdit', ['list'=>$acc['list']])
                    @endif

                </div>
            </div>
        @endforeach

        <div class="text-end mt-3">
            <button type="submit" class="btn btn-success">Enregistrer les modifications</button>
        </div>

    </form>
</div>
@endsection
