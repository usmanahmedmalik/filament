<x-layouts.app>

    {{-- HERO SECTION --}}
    <div class="hero"
         style="background-image: url('{{ setting('home_main_image') ? Storage::url(setting('home_main_image')) : '' }}');">

        <div>
            <h1>{{ setting('home_title') }}</h1>
            <p>{{ setting('home_subtitle') }}</p>

            @if(setting('home_button_text'))
                <a class="button" href="/about">
                    {{ setting('home_button_text') }}
                </a>
            @endif
        </div>
    </div>

    {{-- ABOUT / MISSION SECTION --}}
    <div class="section">
        <h2>Our Mission</h2>
        <p style="font-size: 1.2rem; line-height: 1.7;">
            {{ setting('home_description') }}
        </p>
    </div>

</x-layouts.app>
