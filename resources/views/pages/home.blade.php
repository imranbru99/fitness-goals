@extends('layouts.app')

@section('title', 'Trainaim')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Trainaim</h1>
        <p>Trainaim names a fitness aim, the measure, the target, and the date.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Aims</a>
        </div>
        <ul><li><strong>Aim</strong> — stored on each Fitness Goals record.</li><li><strong>Measure</strong> — stored on each Fitness Goals record.</li><li><strong>Target</strong> — stored on each Fitness Goals record.</li><li><strong>By</strong> — stored on each Fitness Goals record.</li></ul>
    </div>
</section>
@endsection
