<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Liste des projets</title>
  <link rel="stylesheet" href="{{ asset('css/projects-list.css') }}">
</head>
<body>

  <div class="content">
    <div class="container">
      <h2 class="mb-5 text-dark">Liste des projets</h2>

      <div class="table-responsive">
        <table class="table table-striped custom-table bg-white">
          <thead>
            <tr>
              <th scope="col">Nom du projet</th>
              <th scope="col">Date de début</th>
              <th scope="col">Date de fin prévue</th>
              <th scope="col">Progression</th>
              <th scope="col">Mise à jour trimestrielle</th>
              <th scope="col">Actions</th>
            </tr>
          </thead>
          <tbody id="projectsContainer">
            @foreach($projects as $project)
            <tr>
              <td>{{ $project['titre'] }}</td>
              <td>{{ $project['start_date'] }}</td>
              <td>{{ $project['end_date'] }}</td>
              <td>{{ $project['progression'] }}</td>
              <td class="alert-icon">
                @if($project['alert'])
                  ⚠
                @else
                  <button class="viewBtn" onclick="triggerAlert({{ $project['id'] }})">Demander mise à jour</button>
                @endif
              </td>
              <td>
                <button class="viewBtn" onclick="viewDetails({{ $project['id'] }})">Voir les détails</button>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <button class="add-project-btn" onclick="window.location.href='{{ route('projects.create') }}'">Ajouter un projet</button>
    </div>
  </div>

  <script>
    function viewDetails(projectId) {
      window.location.href = '{{ url('/projects') }}/' + projectId + '/activities';
    }

    function triggerAlert(projectId) {
      // For simplicity, redirect or use AJAX, but since matching logic, perhaps keep simple
      alert('Alert triggered for project ' + projectId);
    }
  </script>

</body>
</html>
