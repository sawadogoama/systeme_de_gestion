<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Ajouter un contact</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="container">

    <h2>Ajouter un contact</h2>

    <form method="POST" action="{{ route('contacts.store') }}">
        @csrf

        <div class="form-group">
            <label>Nom</label>
            <input type="text" name="nom" required>
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" required>
        </div>

        <div class="form-group">
            <label>Téléphone</label>
            <input type="text" name="telephone" required>
        </div>

        <button type="submit">Enregistrer</button>

    </form>

    <br>

    <a href="{{ route('contacts.index') }}">Retour</a>

</div>

</body>
</html>