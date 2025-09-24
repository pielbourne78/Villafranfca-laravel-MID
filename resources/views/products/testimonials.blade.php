@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1>What Our Customers Say</h1>
    <div class="row mt-4">
        <div class="col-md-4">
            <blockquote class="blockquote">
                <p class="mb-0">"Amazing service and super fast delivery!"</p>
                <footer class="blockquote-footer">Maria, <cite>Quezon City</cite></footer>
            </blockquote>
        </div>
        <div class="col-md-4">
            <blockquote class="blockquote">
                <p class="mb-0">"The best place to find gadgets I need!"</p>
                <footer class="blockquote-footer">John, <cite>Makati</cite></footer>
            </blockquote>
        </div>
        <div class="col-md-4">
            <blockquote class="blockquote">
                <p class="mb-0">"Quality products and excellent customer support."</p>
                <footer class="blockquote-footer">Sarah, <cite>Manila</cite></footer>
            </blockquote>
        </div>
    </div>
</div>
@endsection