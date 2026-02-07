@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Criminal Defense</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Aggressive defense when your freedom and reputation are on the line.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Relentless Legal Defense</h2>
                    <p>When facing criminal charges, the stakes could not be higher. Our defense team is known for its
                        aggressive, tactical approach and is dedicated to protecting the rights of individuals and
                        organizations in the most challenging environments.</p>

                    <h3 class="mt-5 text-gold">Core Focus Areas:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>White-Collar Crimes:</strong>
                            Defense against fraud, embezzlement, and regulatory violations.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>High-Profile
                                Litigation:</strong> Navigating cases with significant public and legal exposure.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Federal & State
                                Appeals:</strong> Seeking justice through rigorous post-conviction advocacy.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Regulatory
                                Investigations:</strong> Protecting clients during government and agency inquiries.</li>
                    </ul>

                    <p class="mt-4">We leave no stone unturned in building a powerful defense, leveraging advanced
                        investigative techniques to secure the best possible outcome.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Get Immediate Help</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection