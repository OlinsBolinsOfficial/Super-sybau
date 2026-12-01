
<h1>Sākumlapa</h1>

@auth
    <p>Sveiks, {{ Auth::user()->first_name }}</p>
@endauth

@guest
    <p>Sveiki, viesi!</p>
@endguest