@extends('master-layout')
@section('content')
    <br>

    <!-- CONTACT -->
    <section id="kontak" class="section container">
        <h2 class="neon-text">Contact Us</h2> <br>
        <p class="kicker"><strong>"Looking for color variations, futuristic components, or a more dynamic style? Drop your message here."</strong></p> <br>
        <form class="grid cols-2 card" onsubmit="event.preventDefault(); alert('Terima kasih! Pesan terkirim.');">
        <div>
            <label for="nama">Name</label>
            <input id="nama" name="nama" placeholder="Full name" required />
        </div>
        <div>
            <label for="email">E-mail</label>
            <input id="email" name="email" type="email" placeholder="E-mail" required />
        </div>
        <div style="grid-column: span 2;">
            <label for="pesan">Message</label>
            <textarea id="pesan" name="pesan" rows="4" placeholder="Write down your needs…"></textarea>
        </div>
        <div style="grid-column: span 2; display:flex; gap:12px; justify-content:flex-end;">
            <button class="btn btn-ghost" type="reset">Reset</button>
            <button class="btn btn-primary" type="submit">Submit</button>
        </div>
        </form>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">© 2025 Neon/Future — Made with love and neon light ✨</div>
    </footer>
@endsection