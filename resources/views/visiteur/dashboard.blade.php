@extends('visiteur.base')

@section('content')


			<section class="relative about-banner">	
				<div class="overlay overlay-bg"></div>
				<div class="container">				
					<div class="row d-flex align-items-center justify-content-center">
						<div class="about-content col-lg-12">
							<h1 class="text-white">
								Accueil				
							</h1>	
						</div>	
					</div>
				</div>
			</section>
			
			<section class="popular-destination-area section-gap">
				<div class="container">
		            <div class="row d-flex justify-content-center">
		                <div class="menu-content pb-70 col-lg-8">
		                    <div class="title text-center">
		                        <h1 class="mb-10">Décrouvrez nos sites disponibles </h1>
		                    </div>
		                </div>
		            </div>						
				<div class="row">
    @foreach ($sites as $site)
        <div class="col-lg-4 mb-4">
            <div class="single-destination relative">
                <div class="thumb relative">
                    <div class="overlay overlay-bg"></div>
                    <a href="{{ route('sites.show', $site->id) }}">
                        <img class="img-fluid fixed-image" src="{{ asset('storage/' . $site->image) }}" alt="{{ $site->name }}">
                    </a>
                </div>
                <div class="desc">    
                    <a href="{{ route('sites.show', $site->id) }}" class="price-btn">Explorer</a>            
                    <h4><a href="{{ route('sites.show', $site->id) }}">{{ $site->nom }}</a></h4>
                    <p>{{ $site->localisation }}</p>            
                </div>
            </div>
        </div>
    @endforeach
</div>

				</div>	
        @if ($sites->hasPages())
    <nav>
        <ul class="pagination justify-content-center">
            {{-- Lien précédent --}}
            @if ($sites->onFirstPage())
                <li class="page-item disabled"><span class="page-link">Précédent</span></li>
            @else
                <li class="page-item"><a class="page-link" href="{{ $sites->previousPageUrl() }}">Précédent</a></li>
            @endif

            {{-- Liens numérotés --}}
            @foreach ($sites->getUrlRange(1, $sites->lastPage()) as $page => $url)
                @if ($page == $sites->currentPage())
                    <li class="page-item active"><span class="page-link">{{ $page }}</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $url }}">{{ $page }}</a></li>
                @endif
            @endforeach

            {{-- Lien suivant --}}
            @if ($sites->hasMorePages())
                <li class="page-item"><a class="page-link" href="{{ $sites->nextPageUrl() }}">Suivant</a></li>
            @else
                <li class="page-item disabled"><span class="page-link">Suivant</span></li>
            @endif
        </ul>
    </nav>
    @endif



			</section>

@endsection