@extends('user.layout')

@section('content')


    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Ethical Practices</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Upholding the highest standards of integrity and transparency.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4">Integrity Above All</h2>
                    <p class="text-white">At Lex & Justitia, we believe that ethical practice is the foundation of true
                        justice. We are committed to maintaining the highest standards of professional conduct, ensuring
                        that every client receives honest, transparent, and principled representation.</p>
                    <p class="text-white">Our reputation is built on trust. We operate with complete transparency
                        regarding our fees, strategies, and the potential outcomes of your case. We are dedicated to
                        serving not only our clients but also the greater cause of justice.</p>
                    <div class="mt-5">
                        <a href="{{route('about')}}" class="btn btn-gold">About Our Firm</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection