@extends('user.layout')

@section('content')



    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Strategic Advocacy</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Innovative legal strategies tailored to your unique objectives.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4">Tailored Legal Strategy</h2>
                    <p class="text-white">One size does not fit all when it comes to the law. We pride ourselves on
                        developing bespoke legal strategies that are meticulously crafted to meet the specific needs and
                        goals of each client. Our approach is proactive, innovative, and adaptive.</p>
                    <p class="text-white">Whether negotiating a merger or litigating a dispute, we anticipate challenges
                        and devise creative solutions to overcome them. Our strategic advocacy ensures that you are
                        always several steps ahead.</p>
                    <div class="mt-5">
                        <a href="{{route('services')}}" class="btn btn-gold">Explore Our Services</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection