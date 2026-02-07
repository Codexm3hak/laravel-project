@extends('user.layout')

@section('content')

    <!-- Header -->
    <section class="py-5 text-center bg-black">
        <div class="container">
            <h1 class="display-4 fw-bold">Expert Lawyers</h1>
            <div class="divider mx-auto my-3 bg-gold" style="width: 60px; height: 3px;"></div>
            <p class="lead text-white">Decades of combined experience in high-stakes litigation.</p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="py-5" style="background-color: #050505;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-white">
                    <h2 class="mb-4"> Legal Expertise</h2>
                    <p class="text-white">At Lex & Justitia, our team consists of distinguished legal scholars and
                        seasoned litigators who have shaped the landscape of modern jurisprudence. With decades of
                        combined experience in high-stakes environments, we bring a level of tactical acumen that is
                        unmatched in the industry.</p>
                    <p class="text-white">We don't just interpret the law; we leverage it to open new pathways for our
                        clients. Our attorneys are recognized globally for their expertise and have a proven track
                        record of securing favorable outcomes in the most complex cases.</p>
                    <div class="mt-5">
                        <a href="{{route('cases')}}" class="btn btn-gold">View Case Results</a>
                    </div>
                </div>
            </div>
        </div>
    </section>


@endsection