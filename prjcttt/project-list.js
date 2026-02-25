// Reference to table body
const container = document.getElementById("projectsContainer");

// Render all projects
function renderProjects() {
  // Load projects from sessionStorage
  const projects = JSON.parse(sessionStorage.getItem('projects')) || [];
  container.innerHTML = "";

  projects.forEach(projet => {
    const tr = document.createElement("tr");

    tr.innerHTML = `
      <td>${projet.titre}</td>
      <td>${projet.start_date}</td>
      <td>${projet.end_date}</td>
      <td>${projet.progression}</td>
      <td class="alert-icon">
        ${projet.alert ? "⚠" : `<button class="viewBtn" onclick="triggerAlert(${projet.id})">Demander mise à jour</button>`}
      </td>
      <td>
        <button class="viewBtn" onclick="viewDetails(${projet.id})">Voir les détails</button>
      </td>
    `;

    container.appendChild(tr);
  });
}

// Function to view project details (placeholder)
function viewDetails(projectId) {
  window.location.href = '../activity-page.html?projectId=' + projectId;
}

// Function to trigger alert for quarterly update
function triggerAlert(projectId) {
  let projects = JSON.parse(sessionStorage.getItem('projects')) || [];
  projects = projects.map(projet => {
    if (projet.id === projectId) projet.alert = true;
    return projet;
  });

  sessionStorage.setItem('projects', JSON.stringify(projects));
  renderProjects();
}

// Initial render
renderProjects();
