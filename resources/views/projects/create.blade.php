<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Ajouter un projet</title>
  <link rel="stylesheet" href="{{ asset('css/add-project.css') }}">
</head>
<body>
  <!-- Bouton retour -->
  <button id="backBtn" onclick="history.back()">← Retour</button>

  <form id="addProjectForm" method="POST" action="{{ route('projects.store') }}">
    @csrf
    <h2>Ajouter un nouveau projet</h2>

    <label for="name">Nom du projet</label>
    <input type="text" name="name" id="name" required>

    <label for="start_date">Date de début</label>
    <input type="date" name="start_date" id="start_date" required>

    <label for="end_date">Date de fin prévue</label>
    <input type="date" name="end_date" id="end_date" required>

    <label for="description">Description (optionnelle)</label>
    <textarea name="description" id="description"></textarea>

    <button type="submit">Ajouter le projet</button>
  </form>
</body>
</html>
