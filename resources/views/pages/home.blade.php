@extends('layouts.app')

@section('title', 'Pujalist')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Hinduism</p>
        <h1>Pujalist</h1>
        <p>Pujalist is the checklist for one puja: the items on the thali, who will lead, and whether the sankalpa was spoken.</p>
        <p>Diwali 2026 fell on 8 November. Early December is Margashirsha, after the lamps, with Pausha and Makar Sankranti still ahead in January 2027. A temple office still takes tithi and nakshatra from its local panchang, not from a single national clock.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Puja</a></div>
        <ul><li><strong>Puja</strong> — recorded on each puja row.</li><li><strong>Offered</strong> — recorded on each puja row.</li><li><strong>Thali</strong> — recorded on each puja row.</li><li><strong>Leader</strong> — recorded on each puja row.</li><li><strong>Sankalpa spoken</strong> — recorded on each puja row.</li><li><strong>At home</strong> — recorded on each puja row.</li><li><strong>Steps</strong> — recorded on each puja row.</li></ul>
    </div>
</section>
@endsection
