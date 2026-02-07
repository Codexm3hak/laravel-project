@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Tax Law</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Minimizing liability and maximizing compliance globally.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Advanced Tax Legal Counsel</h2>
                    <p>In a complex global tax environment, strategic planning and compliance are essential. Our tax law
                        practice offers sophisticated counsel to help businesses and individuals navigate the intricacies of
                        tax regulations while optimizing their financial position.</p>

                    <h3 class="mt-5 text-gold">Our Specialist Services:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Corporate Taxation:</strong>
                            Strategic planning for domestic and international tax structures.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Tax Controversy &
                                Litigation:</strong> Resolving disputes with tax authorities at all levels.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Individual Wealth
                                Management:</strong> Optimizing tax liability for high-net-worth individuals.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Regulatory Compliance:</strong>
                            Ensuring full adherence to evolving tax laws and reporting requirements.</li>
                    </ul>

                    <p class="mt-4">We provide clear, actionable advice that balances regulatory compliance with financial
                        efficiency, helping you achieve long-term fiscal stability.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Optimize Your Tax Strategy</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection