<x-layout>

{% block content %}
	<div class="bs-docs-section clearfix">
		<div class="row">
			<div class="col-8">
                {{-- Question 3 --}}
				<div class="row">
					<iframe width="560" height="500" src=""
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                    </iframe>
                    <h2 class="my-4"> -  <i class="fa-solid fa-user"></i></h2>
                    <div class="">
				        <p class="lead"></p>
                        <h4>À propos</h4>
                        <p></p>
                    </div>
				</div>
			</div>
			<div class="col-4">
                <h4>Commentaires</h4>
                {{-- Question 3 --}}

                <div class="card mb-4">
                    <div class="card-body">
                        <p>Un commentaire</p>
                        <div class="d-flex justify-content-between">
                            <div class="d-flex flex-row align-items-center">
                                <p class="small text-muted mb-0">2026-05-28 10:22:17</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Question 3: votre formulaire va ici --}}
            </div>
		</div>
	</div>

@push('styles')
    <link rel="stylesheet" href="{{ asset('styles/q3.css') }}">
@endpush
</x-layout>
