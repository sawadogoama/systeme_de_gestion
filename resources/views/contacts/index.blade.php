<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Liste des contacts</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

<div class="container">

    <h2>Liste des contacts</h2>

    <a class="btn-add" href="{{ route('contacts.create') }}">Ajouter un contact</a>

    <table>

        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody>
            @foreach($contacts as $contact)
            <tr>
                <td>{{ $contact->nom }}</td>
                <td>{{ $contact->email }}</td>
                <td>{{ $contact->telephone }}</td>
                <td>

                    <!-- LIENS BIEN VISIBLES -->
                    <a href="#" class="edit">Modifier</a>

                    <a href="#" class="delete"
                       onclick="return confirm('Voulez-vous supprimer ?')">
                       Supprimer
                    </a>

                </td>
            </tr>
            @endforeach
        </tbody>

    </table>

</div>

</body>
</html>