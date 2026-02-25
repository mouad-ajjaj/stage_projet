document.addEventListener("DOMContentLoaded", () => {
  const modal = document.getElementById("projectModal");
  const btn = document.getElementById("addProjectBtn");
  const span = document.getElementsByClassName("close")[0];
  const form = document.getElementById("projectForm");
  const table = document.querySelector("#project-list table tbody");
  const steps = document.querySelectorAll(".form-step");
  let currentStep = 0;

  // --- Modal open/close ---
  btn.onclick = () => modal.style.display = "block";
  span.onclick = () => modal.style.display = "none";
  window.onclick = (event) => { 
    if (event.target == modal) modal.style.display = "none"; 
  }

  // --- Step navigation ---
  function showStep(step) {
    steps.forEach((s, i) => s.classList.toggle("active", i === step));
  }
  showStep(currentStep);

  document.querySelectorAll(".next-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      // Optional: Add validation per step here
      if (currentStep < steps.length - 1) {
        currentStep++;
        showStep(currentStep);
      }
    });
  });

  document.querySelectorAll(".prev-btn").forEach(btn => {
    btn.addEventListener("click", () => {
      if (currentStep > 0) {
        currentStep--;
        showStep(currentStep);
      }
    });
  });

  // --- Form submission ---
  form.onsubmit = (e) => {
    e.preventDefault();

    // Collect values
    const name = document.getElementById("projectName").value;
    const dept = document.getElementById("department").value;
    const endDate = document.getElementById("endDate").value;
    const target = document.getElementById("target").value || "-";
    const completion = document.getElementById("completion").value || "-";
    const difficulty = document.getElementById("difficulty").value || "-";
    const comments = document.getElementById("comments").value || "-";

    // Insert row (keeping your current CSS and table layout)
    const row = table.insertRow();
   row.innerHTML = `
  <td>${name}</td>
  <td>${dept}</td>
  <td>${endDate}</td>
  <td>${comments || '-'}</td>        <!-- indicateurs -->
  <td>${target}</td>
  <td>${completion}</td>
  <td>
    <button class="edit-btn">
      <i class="fa fa-edit"></i>
    </button>
    <button class="delete-btn">
      <i class="fa fa-trash"></i>
    </button>
  </td>


    `;

    // Close modal and reset form/steps
    modal.style.display = "none";
    form.reset();
    currentStep = 0;
    showStep(currentStep);

    // Optional: Add delete functionality
    row.querySelector(".delete-btn").addEventListener("click", () => row.remove());
    // Optional: Add edit functionality if needed
    // row.querySelector(".edit-btn").addEventListener("click", () => { ... });
  };
});
document.addEventListener("DOMContentLoaded", () => {
  const addBtn = document.querySelector(".add-indicateur-btn");
  const container = document.getElementById("indicateurs-container");
  let indicateurCount = 1;

  addBtn.addEventListener("click", () => {
    indicateurCount++;
    const newField = document.createElement("div");
    newField.innerHTML = `
      <label for="indicateur-${indicateurCount}">Indicateur ${indicateurCount}</label>
      <input type="text" name="indicateur[]" id="indicateur-${indicateurCount}" placeholder="Entrez un indicateur">
    `;
    container.appendChild(newField);
  });
});
