@extends('layouts.app')

@section('title', 'Surveydesk')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Surveydesk</h1>
        <p>Surveydesk stores a question, the survey it belongs to, and the scale.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Surveys</a>
        </div>
        <ul><li><strong>Survey</strong> — stored on each Survey Tool record.</li><li><strong>Question</strong> — stored on each Survey Tool record.</li><li><strong>Scale</strong> — stored on each Survey Tool record.</li><li><strong>Live</strong> — stored on each Survey Tool record.</li></ul>
    </div>
</section>
@endsection
