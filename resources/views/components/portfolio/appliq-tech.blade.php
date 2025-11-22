<section class="card offers appliq-tech">
    <div class="card__main">
        <div class="offers__offers-container">
            @foreach ($offers as $offer)
                @if ($offer->company === "appliQTech")
                    <div class="offers__offer">
                        <i class="{{ $offer->icon }}"></i>
                        <h5>{{ $offer->title }}</h5>
                    </div>                    
                @endif
            @endforeach
        </div>
    </div>
    
    <div class="card__secondary">
        <h3 class="offers__secondary-title">Potrzebujesz nowoczesnej strony internetowej?</h3>
        <p class="offers__secondary-description">
            Nasza firma tworzy unikalne projekty dopasowane do Twoich potrzeb. Z nami wyróżnisz się w sieci i przyciągniesz nowych klientów. 
            Zainwestuj w profesjonalną stronę i rozwijaj swój biznes online!
        </p>
        <h4 class="offers__secondary-title">
            Skontaktuj się z nami, a my stworzymy!
        </h4>
        <div class="offers__photo-container">
            <img class="photo" src="{{ asset('storage/images/appliQTech.png') }}" alt="Portfolio - photo of me">
            <h2>AppliQTech</h2>
        </div>
        <div class="offers__secondary-link">
            <a class="link link--button" href="https://appliqtech.com/home">See our page!</a>
        </div>
    </div>
</section>