@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Real Estate Law</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Strategic guidance for complex property transactions.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Comprehensive Property Legal Services</h2>
                    <p>Real estate transactions involve significant investment and complex legal requirements. Our firm
                        provides expert guidance for commercial and residential property matters, ensuring that your
                        interests are protected at every stage.</p>

                    <h3 class="mt-5 text-gold">Key Service Areas:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Commercial
                                Transactions:</strong> Navigating acquisitions, sales, and complex leasing.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Residential Real
                                Estate:</strong> Ensuring smooth and secure property transfers.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Land Use & Zoning:</strong>
                            Resolving regulatory and development challenges.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Property Disputes:</strong>
                            Skilled advocacy in litigation and resolution of property-related conflicts.</li>
                    </ul>

                    <p class="mt-4">Whether you are a developer, investor, or homeowner, we offer the strategic insight
                        needed to achieve your real estate objectives.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Consult a Real Estate Expert</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection