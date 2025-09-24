@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h1>Contact Us</h1>
    <form class="mt-4">
        <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input type="text" class="form-control" id="name" placeholder="Enter your name">
        </div>
        <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input type="email" class="form-control" id="email" placeholder="Enter your email">
        </div>
        <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" id="message" rows="4" placeholder="Write your message"></textarea>
        </div>
        <button class="btn btn-primary">Send</button>
    </form>
</div>
@endsection