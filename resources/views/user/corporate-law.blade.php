@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Corporate Law</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Strategic counsel for the modern business landscape.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4 text-gold">Corporate Legal Solutions</h2>
                    <p>In today's rapidly evolving global economy, businesses require legal counsel that is both proactive
                        and strategic. Our corporate law practice is dedicated to providing comprehensive solutions that
                        protect your interests and drive growth.</p>

                    <h3 class="mt-5 text-gold">Our Expertise Includes:</h3>
                    <ul class="list-unstyled mt-3">
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Mergers &
                                Acquisitions:</strong> Navigating complex domestic and international transactions.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Corporate Governance:</strong>
                            Ensuring compliance and best practices at every level.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Entity Formation:</strong>
                            Guiding startups and established firms in selecting the right structure.</li>
                        <li class="mb-3"><i class="fas fa-check text-gold me-2"></i> <strong>Contract Negotiation:</strong>
                            Crafting agreements that mitigate risk and maximize value.</li>
                    </ul>

                    <p class="mt-4">We act as a true partner to our clients, offering data-driven insights and tactical
                        acumen to solve high-stakes challenges.</p>

                    <div class="mt-5">
                        <a href="{{route('contact')}}" class="btn btn-gold">Consult Our Team</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection