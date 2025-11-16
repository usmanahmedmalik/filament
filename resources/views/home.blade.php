<x-layouts.app>

    <div class="hero p1">
        <div class="fade-in">
            <h1>{{ setting('home_title') ?? 'Welcome' }}</h1>
            <p>{{ setting('home_subtitle') ?? 'Modern parallax scroll demo' }}</p>
        </div>
    </div>

    <div class="section">
        <div class="section-content fade-in">
            <h2>Section One</h2>
            <p>Lorem ipsum dolor sit amet, adipiscing elit.</p>
            <div class="divider"></div>
            <p>Curabitur tincidunt quam sed risus dignissim.</p>
        </div>
    </div>

    <div class="parallax p2"></div>

    <div class="section">
        <div class="section-content fade-in">
            <h2>Section Two</h2>
            <p>Aliquam accumsan nibh nec laoreet rutrum.</p>
            <div class="divider"></div>
            <p>Duis volutpat urna sit amet leo lobortis.</p>
        </div>
    </div>

    <div class="parallax p3"></div>

    <div class="section">
        <div class="section-content fade-in">
            <h2>Section Three</h2>
            <p>Donec tempus felis vel lectus lacinia efficitur.</p>
            <div class="divider"></div>
            <p>Integer viverra pharetra dui vitae posuere.</p>
        </div>
    </div>

</x-layouts.app>
