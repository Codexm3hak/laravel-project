@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Family Law</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Compassionate representation for life's most personal transitions.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Dedicated Family Advocacy</h2>
                    <p>Family matters require a delicate balance of legal expertise and emotional intelligence. Our firm
                        provides compassionate yet firm representation to help you navigate complex personal legal issues
                        with confidence and dignity.</p>

                    <h3 class="mt-5 text-gold">Practice Areas:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Divorce & Separation:</strong>
                            Protecting your rights and assets during dissolution.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Child Custody &
                                Support:</strong> Prioritizing the best interests of your children.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Estate Planning:</strong>
                            Securing your legacy and providing for your loved ones.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Prenuptial Agreements:</strong>
                            Building a clear foundation for your future together.</li>
                    </ul>

                    <p class="mt-4">Our approach is tailored to your unique circumstances, ensuring that your voice is heard
                        and your family's future is protected.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Request a Consultation</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection