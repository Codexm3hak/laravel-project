@extends('user.layout')

@section('content')


    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Goal Driven</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Relentlessly focused on achieving the best possible outcome.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4">Results That Matter</h2>
                    <p class="text-white">We are a results-oriented firm. Every action we take is calculated to move you
                        closer to your goals. We understand that in legal matters, the outcome is everything. That's why
                        we bring our full resources, experience, and dedication to bear on every case.</p>
                    <p class="text-white">From the initial consultation to the final verdict or settlement, we are
                        relentless advocates for your cause. Your success is our success.</p>
                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Contact Us Today</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection