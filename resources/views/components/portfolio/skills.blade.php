<section id="skills" class="card skills">
    <div class="card__solo">
        <h1 class="skills__main-title">My skils:</h1>
        <div class="skills__container">
            @foreach ($skills as $skill)
                <div class="skills__skill">
                    <x-progressbar :skill="$skill"/>
                    <h4>{{ $skill->title }}</h4>
                    <p>{{ $skill->short_description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>