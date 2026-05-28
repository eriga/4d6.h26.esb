<x-layout>

    <div class="page-header" id="banner">
        <div class="row">
            <div class="col-lg-8 col-md-7 col-sm-6">
                <h1>Catégories</h1>
            </div>
        </div>
    </div>
    <div class="bs-docs-section clearfix">
        <div class="row">
            {{-- Question 1 --}}
            <div class="col-2 p-2">
                <a href="#question2"><img class="img-category" src="/images/categories/490744-285x380.jpg" alt=""></a>
                <a href="#question2"><h5>Stardew Valley</h4></a>
                <p>0 chaine en diffusion</p>
            </div>

        </div>
    </div>


@push('styles')
    <link rel="stylesheet" href="{{ asset('styles/q1.css') }}">
@endpush
</x-layout>
