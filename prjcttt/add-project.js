// Reference to the form
const form = document.getElementById('addProjectForm');

form.addEventListener('submit', function(e) {
  e.preventDefault();

  // Get existing projects or start empty
  let projects = JSON.parse(sessionStorage.getItem('projects')) || [];

  // Create new project object
  const projetData = {
    id: Date.now(), // unique ID
    titre: document.getElementById('name').value,
    start_date: document.getElementById('start_date').value,
    end_date: document.getElementById('end_date').value,
    description: document.getElementById('description').value,
    progression: "0%", // default progression
    alert: false,
    activities: [] // array to hold activities
  };

  // Add the new project
  projects.push(projetData);

  // Save back to sessionStorage
  sessionStorage.setItem('projects', JSON.stringify(projects));

  // Redirect to Projects List page
  window.location.href = 'projects-list.html';
});
