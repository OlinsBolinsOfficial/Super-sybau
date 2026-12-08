
<h1>Sākumlapa</h1>

@auth
    <p>Sveiks, {{ Auth::user()->first_name }}</p>

    <form method="POST" action="/logout">
        @csrf
        <button type="submit">Atteikties</button>
    </form>
    <a href="/secret">Slepenā lapa</a>
@endauth

@guest
    <p>Sveiki, viesi!</p>
    <a href="/login">Pierakstīties</a>
@endguest