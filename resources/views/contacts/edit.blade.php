<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier contact</title>
</head>

<body>

<div class="container">

    <h2>Modifier contact</h2>

    <form action="{{ route('contacts.update', $contact->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label>Nom</label>
            <input type="text" name="nom" value="{{ $contact->nom }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ $contact->email }}" required>
        </div>

        <div>
            <label>Téléphone</label>
            <input type="text" name="telephone" value="{{ $contact->telephone }}" required>
        </div>

        <button type="submit">
            Modifier
        </button>

    </form>

    <a href="{{ route('contacts.index') }}">Retour</a>

</div>

</body>
</html>