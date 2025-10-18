@extends('master-layout')
@section('content')
    <br><br>

    <!-- FEATURES -->
    <section id="features" class="section container">
    <h2 class="neon-text">Main Features</h2>
    <br />
    <p class="kicker">
        Ready-to-use components with neon effects: buttons, cards, badges, and responsive layouts.
    </p>
    <br />

    <div class="grid cols-3">
        <!-- 1 -->
        <article class="card glow floaty">
        <span class="badge"><span class="dot"></span> Glow Button</span>
        <h3>Neon Aura CTA</h3>
        <p>
            Primary button with blue→purple gradient and smooth animated outline to boost conversions.
        </p>
        </article>

        <!-- 2 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-blue)"></span> Neon
            Cards</span
        >
        <h3>Transparent Cards</h3>
        <p>
            Semi-transparent cards with neon borders and soft glow, perfect for feature highlights.
        </p>
        </article>

        <!-- 3 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-purple)"></span> Responsive
            Grid</span
        >
        <h3>Flexible Layout</h3>
        <p>
            12-column grid and responsive utilities ensure clean display on small to large screens.
        </p>
        </article>

        <!-- 4 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-green)"></span> Neon
            Typography</span
        >
        <h3>Futuristic Glow Text</h3>
        <p>
            Headings and main texts with blue–purple glow effects, delivering a modern & digital vibe.
        </p>
        </article>

        <!-- 5 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-blue)"></span> Animated
            Icons</span
        >
        <h3>Moving Icons</h3>
        <p>
            SVG icons with subtle neon glow animation to enhance visual communication.
        </p>
        </article>

        <!-- 6 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-purple)"></span>
            Dark/Light Mode</span
        >
        <h3>Instant Theme Switch</h3>
        <p>
            Interactive toggle to seamlessly switch between neon dark and neon light modes.
        </p>
        </article>

        <!-- 7 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-green)"></span>
            Responsive</span
        >
        <h3>Mobile Friendly</h3>
        <p>
            Auto-adjusting grid design for smoother user experience across mobile devices.
        </p>
        </article>

        <!-- 8 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-blue)"></span> Smooth
            Animation</span
        >
        <h3>Transition Effects</h3>
        <p>
            Hover and glow transitions provide an elegant touch to every interaction.
        </p>
        </article>

        <!-- 9 -->
        <article class="card">
        <span class="badge"
            ><span class="dot" style="background: var(--neon-purple)"></span> Neon
            Forms</span
        >
        <h3>Glowing Forms</h3>
        <p>
            Input fields and form buttons with interactive neon borders, making forms stylish and user-friendly.
        </p>
        </article>
    </div>
    </section>
@endsection