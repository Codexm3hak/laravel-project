@extends('user.layout')

@section('content')


    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Our Services</h1>
            <p class="lead text-white">Comprehensive legal solutions for complex challenges.</p>
        </div>
    </section>

    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row g-4">
                <!-- Service 1 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-landmark fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-gold ">Corporate Law</h3>
                            <p class="card-text text-white">Strategic counsel for mergers, acquisitions, and corporate
                                governance matters.</p>
                            <a href="{{ route('corporate-law') }}" class="btn btn-sm btn-outline-warning mt-3">Learn
                                More</a>
                        </div>
                    </div>
                </div>
                <!-- Service 2 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-users fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-gold">Family Law</h3>
                            <p class="card-text text-white">Compassionate representation in divorce, custody, and estate
                                planning.</p>
                            <a href="{{ route('family-law') }}" class="btn btn-sm btn-outline-warning mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <!-- Service 3 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-user-shield fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-gold">Criminal Defense</h3>
                            <p class="card-text text-white">Aggressive defense for white-collar crimes and high-profile
                                cases.</p>
                            <a href="{{ route('criminal-defense') }}" class="btn btn-sm btn-outline-warning mt-3">Learn
                                More</a>
                        </div>
                    </div>
                </div>
                <!-- Service 4 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-file-contract fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-gold">Intellectual Property</h3>
                            <p class="card-text text-white">Protecting your innovations, trademarks, and creative works
                                globally.</p>
                            <a href="{{ route('intellectual-property') }}" class="btn btn-sm btn-outline-warning mt-3">Learn
                                More</a>
                        </div>
                    </div>
                </div>
                <!-- Service 5 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-home fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-gold">Real Estate</h3>
                            <p class="card-text text-white">Navigating complex commercial and residential property
                                transactions.</p>
                            <a href="{{ route('real-estate') }}" class="btn btn-sm btn-outline-warning mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
                <!-- Service 6 -->
                <div class="col-md-4">
                    <div class="card card-custom h-100 text-center p-4">
                        <div class="card-body">
                            <i class="fas fa-chart-line fa-3x text-gold mb-3"></i>
                            <h3 class="card-title h4 text-white">Tax Law</h3>
                            <p class="card-text text-white">Minimizing liability and maximizing compliance for
                                businesses and individuals.</p>
                            <a href="{{ route('tax-law') }}" class="btn btn-sm btn-outline-warning mt-3">Learn More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection