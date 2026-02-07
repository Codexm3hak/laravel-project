@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Intellectual Property</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Protecting your innovations and creative legacy globally.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Global IP Protection</h2>
                    <p>In a world driven by ideas, intellectual property is your most valuable asset. Our IP practice is
                        dedicated to securing, managing, and enforcing your trademarks, patents, and copyrights on a global
                        scale.</p>

                    <h3 class="mt-5 text-gold">Strategic Services:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Trademarks & Branding:</strong>
                            Securing and defending your unique identity in the marketplace.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Patent Strategy:</strong>
                            Protecting your technological innovations and trade secrets.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Copyright Enforcement:</strong>
                            Safeguarding creative works from unauthorized use and infringement.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Licensing Agreements:</strong>
                            Maximizing the commercial value of your intellectual assets.</li>
                    </ul>

                    <p class="mt-4">We combine deep technical knowledge with legal expertise to provide comprehensive IP
                        solutions that support your business goals.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Protect Your Ideas</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection