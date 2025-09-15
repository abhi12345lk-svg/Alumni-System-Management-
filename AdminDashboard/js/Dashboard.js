// ==========================
// Sidebar Page Navigation
// ==========================
const pages = [
  "dashboard", "events", "jobboard", "gallery", "donations",
  "alumniDir", "students", "staff", "admins",
  "feedback", "news", "friends", "profile"
];


// Show Page
function showPage(pageId, event = null) {
  // Hide all pages
  pages.forEach(id => document.getElementById(id)?.classList.remove('active'));

  // Show selected page
  const page = document.getElementById(pageId);
  if (page) page.classList.add('active');

  // Remove active class from all sidebar links
  document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));

  // Add active class to clicked link
  if (event) event.currentTarget.classList.add('active');

  // Open parent submenu if page inside submenu
  const link = document.querySelector(`.nav-link[onclick*="${pageId}"]`);
  const submenu = link?.closest('.submenu');
  if (submenu) submenu.classList.add('open');

  // Save last active page
  localStorage.setItem("lastSidebarPage", pageId);
}

// Toggle Submenu
function toggleSubmenu(event) {
  event.preventDefault();
  const submenu = event.currentTarget.nextElementSibling;
  submenu.classList.toggle("open");
}

// On Page Load: Restore Last Active Page
document.addEventListener("DOMContentLoaded", () => {
  let lastPage = localStorage.getItem("lastSidebarPage") || "dashboard";
  showPage(lastPage);
});




// ==========================
// Event Form Submit

document.addEventListener("DOMContentLoaded", function () {
  const upcomingContainer = document.getElementById("upcomingEvents");
  const pastContainer = document.getElementById("pastEvents");

  // Load events from server
  function loadEvents() {
    fetch("fetch_events.php")
      .then(res => res.json())
      .then(events => {
        upcomingContainer.innerHTML = "";
        pastContainer.innerHTML = "";

        if (events.length === 0) {
          upcomingContainer.innerHTML = `<div class="col-12 text-center"><p>No upcoming events yet.</p></div>`;
          pastContainer.innerHTML = `<div class="col-12 text-center"><p>No past events yet.</p></div>`;
          return;
        }

        const today = new Date().toISOString().split("T")[0];

        events.forEach(ev => {
          const card = `
            <div class="card h-100 shadow-sm">
              ${ev.event_image ? `<img src="${ev.event_image}" class="card-img-top" style="height:220px; object-fit:cover;">` : ""}
              <div class="card-body">
                <h5 class="card-title fw-bold">${ev.event_name}</h5>
                <p><strong>Date:</strong> ${ev.event_date} ${ev.event_time || ""}</p>
                <p><strong>Venue:</strong> ${ev.venue}</p>
                <p><strong>Organizer:</strong> ${ev.organizer}</p>
                <p>${ev.description ? ev.description.substring(0, 100) : ""}...</p>
                <div class="d-flex justify-content-end mt-3">
                  <button class="btn btn-sm btn-danger deleteBtn" data-id="${ev.id}">
                    <i class="fas fa-trash"></i> Delete
                  </button>
                </div>
              </div>
            </div>
          `;

          const col = document.createElement("div");
          col.className = "col-md-4";
          col.innerHTML = card;

          // Check if event is past or upcoming
          if (ev.event_date >= today) {
            upcomingContainer.appendChild(col);
          } else {
            pastContainer.appendChild(col);
          }
        });

        // Delete event
        document.querySelectorAll(".deleteBtn").forEach(btn => {
          btn.onclick = function () {
            if (!confirm("Delete this event?")) return;
            const id = this.getAttribute("data-id");
            fetch("delete_event.php?id=" + id)
              .then(res => res.text())
              .then(data => {
                alert(data);
                loadEvents();
              });
          };
        });
      });
  }

  // Initial load
  loadEvents();
});
// ==========================
// Alumni Search / Filter
// ==========================
const searchInput = document.getElementById("searchAlumni");
const filterStatus = document.getElementById("filterStatus");
const alumniCards = document.querySelectorAll(".alumni-card");

function filterAlumni() {
  const searchValue = searchInput?.value?.toLowerCase();
  const statusValue = filterStatus?.value;

  alumniCards.forEach(card => {
    const name = card.getAttribute("data-name").toLowerCase();
    const status = card.getAttribute("data-status");
    card.style.display = (name.includes(searchValue) && (statusValue === "" || status === statusValue)) ? "block" : "none";
  });
}

searchInput?.addEventListener("input", filterAlumni);
filterStatus?.addEventListener("change", filterAlumni);

document.getElementById("alumniSearch")?.addEventListener("keyup", function () {
  const filter = this.value.toLowerCase();
  document.querySelectorAll("#alumniContainer .card").forEach(card => {
    const text = card.innerText.toLowerCase();
    card.parentElement.style.display = text.includes(filter) ? "" : "none";
  });
});





// ==========================
// Job Board JS (updated card layout -> pastel tiles)
// ==========================
document.addEventListener("DOMContentLoaded", () => {
  const jobForm = document.getElementById("jobPostForm");
  const activeContainer = document.getElementById("activeJobs");
  const expiredContainer = document.getElementById("expiredJobs");

  // format JS date to local readable
  function formatDate(d) {
    if (!d) return "";
    const dt = new Date(d);
    if (isNaN(dt)) return d;
    return dt.toLocaleDateString();
  }

  // escape helpers
  function escapeHtml(s) {
    if (!s) return "";
    return String(s).replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
  }
  function escapeUrl(u) {
    if (!u) return "#";
    try { return new URL(u).href; } catch (e) { return "#"; }
  }

  // pastel classes round-robin
  const pastels = ['job-bg-pastel-1', 'job-bg-pastel-2', 'job-bg-pastel-3', 'job-bg-pastel-4'];
  let pastelIndex = 0;

  // build a job tile element (matches new CSS .job-tile structure)
  function buildTile(job) {
    const col = document.createElement("div");
    col.className = "col-md-4";

    const tileWrap = document.createElement("div");
    tileWrap.className = "job-tile position-relative";

    // date badge (top-left)
    const dateBadge = document.createElement("div");
    dateBadge.className = "job-date";
    dateBadge.textContent = job.deadline ? formatDate(job.deadline) : "No deadline";
    tileWrap.appendChild(dateBadge);

    // top area (pastel bg)
    const top = document.createElement("div");
    top.className = "tile-top " + pastels[(pastelIndex++) % pastels.length];

    // logo
    const logoWrap = document.createElement("div");
    logoWrap.className = "job-logo";
    const logoImg = document.createElement("img");
    logoImg.alt = job.company ? escapeHtml(job.company) : "Logo";
    if (job.logo_url) {
      logoImg.src = job.logo_url;
    } else if (job.company) {
      // placeholder with first letter
      const letter = encodeURIComponent((job.company || 'C').charAt(0).toUpperCase());
      logoImg.src = `https://via.placeholder.com/80/eeeeee/aaaaaa?text=${letter}`;
    } else {
      logoImg.src = 'https://via.placeholder.com/80?text=Logo';
    }
    logoWrap.appendChild(logoImg);

    // info
    const info = document.createElement("div");
    info.className = "job-info";
    const comp = document.createElement("div");
    comp.className = "job-company";
    comp.textContent = job.company ? escapeHtml(job.company) : '';
    const title = document.createElement("div");
    title.className = "job-title";
    title.textContent = job.title ? escapeHtml(job.title) : 'Untitled';

    // chips (tags)
    const chips = document.createElement("div");
    chips.className = "job-chips";
    const tags = [];
    if (job.type) tags.push(job.type);
    if (job.department) tags.push(job.department);
    if (job.tags && Array.isArray(job.tags)) tags.push(...job.tags);
    tags.slice(0, 4).forEach(t => {
      const chip = document.createElement("div");
      chip.className = "job-chip";
      chip.textContent = escapeHtml(t);
      chips.appendChild(chip);
    });

    info.appendChild(comp);
    info.appendChild(title);
    info.appendChild(chips);

    top.appendChild(logoWrap);
    top.appendChild(info);
    tileWrap.appendChild(top);

    // bottom row
    const bottom = document.createElement("div");
    bottom.className = "job-bottom";

    const left = document.createElement("div");
    const salary = document.createElement("div");
    salary.className = "job-meta";
    salary.textContent = job.salary ? escapeHtml(job.salary) : (job.compensation || '');
    const loc = document.createElement("div");
    loc.className = "job-loc";
    loc.textContent = job.location ? escapeHtml(job.location) : '';

    left.appendChild(salary);
    left.appendChild(loc);

    const right = document.createElement("div");
    right.style.display = "flex";
    right.style.gap = "8px";
    right.style.alignItems = "center";

    // details button (shows modal/alert)
    const detailsBtn = document.createElement("button");
    detailsBtn.className = "job-details-btn";
    detailsBtn.textContent = "Details";
    detailsBtn.onclick = () => {
      // prefer to show a nice modal — fallback to alert
      if (typeof showJobModal === 'function') {
        showJobModal(job);
      } else {
        const d = `${job.title || ''}\n\n${job.description || ''}\n\nApply: ${job.apply_link || 'n/a'}`;
        alert(d);
      }
    };

    // apply button / link
    let applyEl;
    if (job.apply_link) {
      applyEl = document.createElement("a");
      applyEl.className = "btn btn-sm btn-primary";
      applyEl.href = escapeUrl(job.apply_link);
      applyEl.target = "_blank";
      applyEl.textContent = "Apply";
    } else {
      applyEl = document.createElement("button");
      applyEl.className = "btn btn-sm btn-outline-secondary";
      applyEl.disabled = true;
      applyEl.textContent = "No link";
    }

    right.appendChild(applyEl);
    right.appendChild(detailsBtn);

    bottom.appendChild(left);
    bottom.appendChild(right);

    tileWrap.appendChild(bottom);

    col.appendChild(tileWrap);
    return col;
  }

  // fetch jobs from server and render (existing logic kept)
  async function fetchJobs() {
    try {
      const res = await fetch("fetch_jobs.php");
      const jobs = await res.json();

      activeContainer.innerHTML = "";
      expiredContainer.innerHTML = "";

      if (!Array.isArray(jobs) || jobs.length === 0) {
        activeContainer.innerHTML = '<div class="col-12 text-center text-muted">No active jobs yet.</div>';
        expiredContainer.innerHTML = '<div class="col-12 text-center text-muted">No expired jobs.</div>';
        return;
      }

      const today = new Date().toISOString().split("T")[0];

      const active = jobs.filter(j => !j.deadline || j.deadline >= today)
        .sort((a, b) => {
          const da = a.deadline || "9999-01-01";
          const db = b.deadline || "9999-01-01";
          return da.localeCompare(db);
        });

      const expired = jobs.filter(j => j.deadline && j.deadline < today)
        .sort((a, b) => b.posted_at.localeCompare(a.posted_at));

      if (active.length === 0) {
        activeContainer.innerHTML = '<div class="col-12 text-center text-muted">No active jobs.</div>';
      } else active.forEach(j => activeContainer.appendChild(buildTile(j)));

      if (expired.length === 0) {
        expiredContainer.innerHTML = '<div class="col-12 text-center text-muted">No expired jobs.</div>';
      } else expired.forEach(j => expiredContainer.appendChild(buildTile(j)));

      // bind delete buttons (use event delegation for safety)
      document.querySelectorAll(".btn-delete").forEach(btn => {
        btn.onclick = function () {
          const id = this.dataset.id;
          if (!confirm("Delete this job?")) return;
          fetch("delete_job.php?id=" + encodeURIComponent(id))
            .then(r => r.text())
            .then(txt => {
              alert(txt);
              fetchJobs();
            })
            .catch(err => console.error(err));
        };
      });

    } catch (err) {
      console.error("fetchJobs error:", err);
    }
  }

  // Handle form submit (AJAX) — keep original behavior but support logo file
  jobForm.addEventListener("submit", async (e) => {
    e.preventDefault();
    const fd = new FormData(jobForm);

    // normalize apply_link if present
    let rawUrl = (fd.get("apply_link") || "").trim();
    if (rawUrl) {
      if (!/^https?:\/\//i.test(rawUrl)) rawUrl = "https://" + rawUrl;
      try { rawUrl = new URL(rawUrl).href; }
      catch (err) { alert("Please enter a valid Apply URL."); return; }
      fd.set("apply_link", rawUrl);
    } else {
      fd.set("apply_link", "");
    }

    try {
      const res = await fetch("save_job.php", { method: "POST", body: fd });
      const data = await res.json();
      if (data.status === "success") {
        jobForm.reset();
        fetchJobs();
        alert("Job posted successfully!");
      } else {
        alert("Error: " + (data.msg || "Unknown"));
      }
    } catch (err) {
      console.error("save job error:", err);
      alert("Request failed.");
    }
  });

  // initial load
  fetchJobs();

  // helper: buildTile alias for previous naming
  function buildTile(job) { return buildTile; } // no-op placeholder if referenced elsewhere
});

// =====================
// Event Gallery JS (Permanent Save Fix + New Grid Layout)
// =====================

let images = [];
let sortField = "date";
let sortOrder = "asc";
let gridSize = "md";

// Fetch images from DB
function fetchImages() {
  fetch('fetch_gallery.php')
    .then(res => res.json())
    .then(data => {
      images = data;
      render();
    });
}

// Upload image
function uploadImage(file) {
  if (!file || !/^image\//.test(file.type)) { alert("Only images allowed"); return; }
  const form = new FormData();
  form.append("image", file);

  fetch('save_gallery.php', { method: 'POST', body: form })
    .then(res => res.json())
    .then(res => {
      if (res.status === 'success') fetchImages();
      else alert(res.msg || 'Upload failed');
    });
}

// Delete image
function deleteImage(id) {
  if (!confirm("Delete this image?")) return;
  fetch('delete_gallery.php?id=' + id)
    .then(res => res.json())
    .then(res => { if (res.status === 'success') fetchImages(); else alert(res.msg); });
}

// Render gallery
function render() {
  const grid = document.getElementById("eg-grid");
  grid.className = `gallery-grid ${gridSize}`; // grid size class
  grid.innerHTML = "";

  const q = document.getElementById("eg-search").value.toLowerCase();
  let list = images.filter(img => img.title.toLowerCase().includes(q));

  // Sort
  list.sort((a, b) => {
    let cmp = 0;
    if (sortField === "date") cmp = new Date(a.created_at) - new Date(b.created_at);
    else cmp = a.title.localeCompare(b.title);
    return sortOrder === "asc" ? cmp : -cmp;
  });

  list.forEach(img => {
    const div = document.createElement("div");
    div.className = "gallery-item";

    div.innerHTML = `
      <img src="${img.image_path}" alt="${img.title}">
      <button class="delete-btn">&times;</button>
      <div class="caption">${img.title}</div>
    `;

    // Delete event
    div.querySelector('.delete-btn').onclick = (ev) => {
      ev.stopPropagation();
      deleteImage(img.id);
    };

    // Fullscreen modal event
    div.querySelector('img').onclick = () => {
      const modal = document.getElementById("eg-modal");
      document.getElementById("eg-modal-img").src = img.image_path;
      document.getElementById("eg-modal-caption").innerText = img.title;
      modal.style.display = 'block';
    };

    grid.appendChild(div);
  });
}



// Modal
const modal = document.getElementById("eg-modal");
const modalImg = document.getElementById("eg-modal-img");
const modalCaption = document.getElementById("eg-modal-caption");

document.querySelectorAll(".gallery-item img").forEach(img => {
  img.addEventListener("click", function () {
    modal.style.display = "block";
    modalImg.src = this.src;
    modalCaption.textContent = this.alt;
  });
});
document.getElementById("eg-modal-close").onclick = () => modal.style.display = "none";

// Sorting
document.querySelectorAll(".eg-sort").forEach(btn => {
  btn.addEventListener("click", function () {
    const sortBy = this.dataset.sort;
    const grid = document.getElementById("eg-grid");
    const items = Array.from(grid.children);

    items.sort((a, b) => {
      if (sortBy === "name") return a.dataset.name.localeCompare(b.dataset.name);
      if (sortBy === "date") return new Date(a.dataset.date) - new Date(b.dataset.date);
    });

    grid.innerHTML = "";
    items.forEach(item => grid.appendChild(item));
  });
});

// Order
document.querySelectorAll(".eg-order").forEach(btn => {
  btn.addEventListener("click", function () {
    const order = this.dataset.order;
    const grid = document.getElementById("eg-grid");
    const items = Array.from(grid.children);

    if (order === "desc") items.reverse();

    grid.innerHTML = "";
    items.forEach(item => grid.appendChild(item));
    document.getElementById("eg-order-btn").innerHTML =
      (order === "asc" ? "⬆ Ascending" : "⬇ Descending");
  });
});

// Grid Size
document.querySelectorAll(".eg-grid").forEach(btn => {
  btn.addEventListener("click", function () {
    const size = this.dataset.size;
    const grid = document.getElementById("eg-grid");
    if (size === "sm") grid.style.gridTemplateColumns = "repeat(auto-fill,minmax(180px,1fr))";
    if (size === "md") grid.style.gridTemplateColumns = "repeat(auto-fill,minmax(250px,1fr))";
    if (size === "lg") grid.style.gridTemplateColumns = "repeat(auto-fill,minmax(350px,1fr))";
  });
});





// Event listeners
document.addEventListener("DOMContentLoaded", () => {
  fetchImages();

  document.getElementById("eg-file-top").addEventListener("change", (e) => {
    uploadImage(e.target.files[0]);
    e.target.value = "";
  });

  document.getElementById("eg-search").addEventListener("input", render);

  document.querySelectorAll(".eg-sort").forEach(el => {
    el.addEventListener("click", () => { sortField = el.dataset.sort; render(); });
  });

  document.querySelectorAll(".eg-order").forEach(el => {
    el.addEventListener("click", () => {
      sortOrder = el.dataset.order;
      document.getElementById("eg-order-btn").textContent = sortOrder === 'asc' ? 'Ascending' : 'Descending';
      render();
    });
  });

  document.querySelectorAll(".eg-grid").forEach(el => {
    el.addEventListener("click", () => {
      gridSize = el.dataset.size;
      render();
    });
  });

  document.getElementById("eg-modal-close").onclick = () => document.getElementById("eg-modal").style.display = 'none';
  document.getElementById("eg-modal").onclick = e => { if (e.target.id === 'eg-modal') e.target.style.display = 'none'; };
  document.addEventListener("keydown", e => { if (e.key === 'Escape') document.getElementById("eg-modal").style.display = 'none'; });
});





// Event listeners
document.addEventListener("DOMContentLoaded", () => {
  fetchImages();

  document.getElementById("eg-file-top").addEventListener("change", (e) => {
    uploadImage(e.target.files[0]);
    e.target.value = "";
  });

  document.getElementById("eg-search").addEventListener("input", render);

  document.querySelectorAll(".eg-sort").forEach(el => {
    el.addEventListener("click", () => { sortField = el.dataset.sort; render(); });
  });

  document.querySelectorAll(".eg-order").forEach(el => {
    el.addEventListener("click", () => {
      sortOrder = el.dataset.order;
      document.getElementById("eg-order-btn").textContent = sortOrder === 'asc' ? 'Ascending' : 'Descending';
      render();
    });
  });

  document.querySelectorAll(".eg-grid").forEach(el => {
    el.addEventListener("click", () => {
      gridSize = el.dataset.size;
      render();
    });
  });

  document.getElementById("eg-modal-close").onclick = () => document.getElementById("eg-modal").style.display = 'none';
  document.getElementById("eg-modal").onclick = e => { if (e.target.id === 'eg-modal') e.target.style.display = 'none'; };
  document.addEventListener("keydown", e => { if (e.key === 'Escape') document.getElementById("eg-modal").style.display = 'none'; });
});






// ---- Event Listeners ----
document.addEventListener("DOMContentLoaded", () => {
  loadImages(); // load from storage
  render();

  // Upload from Top bar
  document.getElementById("eg-file-top").addEventListener("change", (e) => {
    handleFiles(e.target.files);
    e.target.value = "";
  });

  // Upload from Tile
  document.getElementById("eg-upload-tile").addEventListener("click", () => {
    document.getElementById("eg-file-tile").click();
  });
  document.getElementById("eg-file-tile").addEventListener("change", (e) => {
    handleFiles(e.target.files);
    e.target.value = "";
  });

  // Search
  document.getElementById("eg-search").addEventListener("input", render);

  // Sorting
  document.querySelectorAll(".eg-sort").forEach((el) =>
    el.addEventListener("click", () => {
      sortField = el.dataset.sort;
      render();
    })
  );

  // Order
  document.querySelectorAll(".eg-order").forEach((el) =>
    el.addEventListener("click", () => {
      sortOrder = el.dataset.order;
      document.getElementById("eg-order-btn").textContent =
        sortOrder === "asc" ? "Ascending" : "Descending";
      render();
    })
  );

  // Grid size
  document.querySelectorAll(".eg-grid").forEach((el) =>
    el.addEventListener("click", () => {
      gridSize = el.dataset.size;
      render();
    })
  );
});

// ---- Modal Close ----
document.getElementById("eg-modal-close").onclick = () => {
  document.getElementById("eg-modal").style.display = "none";
};

// Close on ESC
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") {
    document.getElementById("eg-modal").style.display = "none";
  }
});

// Close on outside click
document.getElementById("eg-modal").onclick = (e) => {
  if (e.target.id === "eg-modal") {
    document.getElementById("eg-modal").style.display = "none";
  }
};




// Donation Page JS


function loadDonors() {
  fetch("fetch_donations.php")
    .then(res => res.json())
    .then(data => {
      let container = document.getElementById("recentDonors");
      container.innerHTML = "";
      data.forEach(donor => {
        let div = document.createElement("div");
        div.className = "text-center donor-card p-2 border rounded shadow-sm";
        div.innerHTML = `
          <img src="${donor.image_path || 'uploads/default.png'}" 
               class="rounded-circle mb-2" width="60" height="60" style="object-fit:cover;" />
          <h6 class="mb-0">${donor.name}</h6>
          <small class="text-success fw-bold">$${donor.amount}</small><br>
          <small class="text-muted">${donor.donated_at}</small>
          <div class="mt-2">
            <button class="btn btn-sm btn-outline-info" onclick="alert('Name: ${donor.name}\\nAmount: $${donor.amount}\\nDate: ${donor.donated_at}')">View</button>
            <button class="btn btn-sm btn-outline-danger" onclick="deleteDonor(${donor.id})">Delete</button>
          </div>
        `;
        container.appendChild(div);
      });
      document.getElementById("donorCount").textContent = data.length;
    });
}

document.getElementById("donationForm").addEventListener("submit", function (e) {
  e.preventDefault();
  let formData = new FormData(this);

  fetch("save_donation.php", { method: "POST", body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        alert("Donation added successfully!");
        this.reset();
        loadDonors();
      } else {
        alert("Error: " + data.msg);
      }
    });
});

function deleteDonor(id) {
  if (!confirm("Delete this donor?")) return;
  let formData = new FormData();
  formData.append("id", id);

  fetch("delete_donation.php", { method: "POST", body: formData })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") loadDonors();
    });
}

// Load donors on page load
loadDonors();


// Alumni Directory

// unified directory actions (approve / deny -> update_status.php then update UI)
// Expects each card DOM to have: data-id and data-type (e.g. data-type="alumni" or "students")
document.addEventListener("DOMContentLoaded", () => {
  const root = document.querySelector("body"); // delegate on body or a closer container if you prefer

  root.addEventListener("click", (e) => {
    const approve = e.target.closest(".approve-btn");
    const reject  = e.target.closest(".reject-btn");

    if (approve) {
      doAction(approve, "approve");
    } else if (reject) {
      doAction(reject, "deny");
    }
  });

  async function doAction(button, action) {
    const card = button.closest(".alumni-card");
    if (!card) return alert("Card not found.");

    const id = card.dataset.id;
    const type = (card.dataset.type || "alumni").toString();
    if (!id) return alert("Invalid record id.");

    // disable all action buttons inside this card while request is running
    const allBtns = card.querySelectorAll(".approve-btn, .reject-btn, .btn-sm");
    allBtns.forEach(b => b.disabled = true);

    try {
      const body = new URLSearchParams({ id: id, action: action, type: type });
      const resp = await fetch("update_status.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: body.toString()
      });

      if (!resp.ok) throw new Error("Server error: " + resp.status);

      const data = await resp.json();
      if (!data.success) throw new Error(data.message || "Unknown server error");

      // update status badge
      const badge = card.querySelector(".status-badge");
      const newStatus = data.status || (action === "approve" ? "approved" : "denied");
      if (badge) {
        badge.textContent = newStatus;
        // normalize classes
        badge.className = "status-badge badge";
        if (newStatus === "approved" || newStatus === "active") badge.classList.add("bg-success");
        else if (newStatus === "denied" || newStatus === "inactive") badge.classList.add("bg-danger");
        else if (newStatus === "pending") badge.classList.add("bg-warning","text-dark");
        else badge.classList.add("bg-secondary");
      }

      // Replace action buttons with view/edit/delete that point to generic files with type param
      const actions = card.querySelector(".action-buttons");
      if (actions) {
        const safeType = encodeURIComponent(type);
        const safeId = encodeURIComponent(id);
        actions.innerHTML = `
          <a href="view.php?type=${safeType}&id=${safeId}" class="btn btn-sm btn-info" title="View"><i class="fas fa-eye"></i></a>
          <a href="edit.php?type=${safeType}&id=${safeId}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
          <a href="delete.php?type=${safeType}&id=${safeId}" onclick="return confirm('Delete this record?');" class="btn btn-sm btn-danger" title="Delete"><i class="fas fa-trash"></i></a>
        `;
      }

    } catch (err) {
      console.error(err);
      alert("❌ " + (err.message || err));
    } finally {
      // re-enable buttons in case innerHTML didn't replace them
      allBtns.forEach(b => b.disabled = false);
    }
  }
});






document.getElementById('studentSearch').addEventListener('input', function () {
  let filter = this.value.toLowerCase();
  document.querySelectorAll('#studentContainer .card').forEach(card => {
    let name = card.querySelector('h5').textContent.toLowerCase();
    let roll = card.querySelector('p').textContent.toLowerCase();
    if (name.includes(filter) || roll.includes(filter)) {
      card.parentElement.style.display = '';
    } else {
      card.parentElement.style.display = 'none';
    }
  });
});





// Dashboard.js
document.addEventListener("DOMContentLoaded", () => {
  // --- Feedback Form Toggle ---
  const addFeedbackBtn = document.getElementById("addFeedbackBtn");
  const feedbackForm = document.getElementById("feedbackFormContainer");
  const cancelFeedback = document.getElementById("cancelFeedback");

  if (addFeedbackBtn && feedbackForm) {
    addFeedbackBtn.addEventListener("click", () => {
      feedbackForm.classList.remove("d-none");
      addFeedbackBtn.disabled = true; // optional
      feedbackForm.scrollIntoView({ behavior: 'smooth' });
    });
  }

  if (cancelFeedback && feedbackForm) {
    cancelFeedback.addEventListener("click", () => {
      feedbackForm.classList.add("d-none");
      addFeedbackBtn.disabled = false; // enable button again
    });
  }

  // --- Existing News Form Toggle (optional) ---
  const addNewsBtn = document.getElementById("myButton");
  const newsForm = document.getElementById("newsFormContainer");
  const cancelNews = document.getElementById("cancelForm");

  if (addNewsBtn && newsForm) {
    addNewsBtn.addEventListener("click", () => {
      newsForm.classList.remove("d-none");
      addNewsBtn.disabled = true;
      newsForm.scrollIntoView({ behavior: "smooth" });
    });
  }

  if (cancelNews && newsForm) {
    cancelNews.addEventListener("click", () => {
      newsForm.classList.add("d-none");
      addNewsBtn.disabled = false;
    });
  }
});


// ---------------------------
// Friends page initializer
// Paste this into Dashboard.js (only once)
// ---------------------------
(function(){
  // helper: get element by id
  function el(id){ try { return document.getElementById(id); } catch(e){ return null; } }

  // helper: check if element is visible
  function isVisible(elm){
    if(!elm) return false;
    const style = window.getComputedStyle(elm);
    return style && style.display !== 'none' && style.visibility !== 'hidden' && elm.offsetParent !== null;
  }

  // safe one-time event attach: uses data attributes to avoid duplicate handlers
  function safeAddEventOnce(elm, ev, fn, key){
    if(!elm) return;
    key = key || (ev + '_' + (fn.name || 'fn'));
    const marker = 'data-friends-' + key;
    if (elm.hasAttribute(marker)) return;
    elm.addEventListener(ev, fn);
    elm.setAttribute(marker, '1');
  }

  // helper: reset a form (clear fields)
  function resetForm(form){
    if(!form) return;
    try { form.reset(); } catch(e){}
    // also clear potential hidden id fields
    const hid = form.querySelector('input[type="hidden"][name="id"]');
    if (hid) hid.value = '';
  }

  // main init that wires UI controls (idempotent per element)
  function initFriendsUI(){
    const friendsRoot = el('friends');
    if(!friendsRoot) return; // fragment not present yet

    // avoid running full init multiple times: use flag on root
    if (friendsRoot._friendsInitialized) return;
    friendsRoot._friendsInitialized = true;

    // DOM elements (may be null if missing)
    const openNewCircle = el('openNewCircle');
    const openNewProfile = el('openNewProfile');
    const friendsFormWrap = el('friendsFormWrap');
    const profileFormWrap = el('profileFormWrap');
    const cancelFriendsForm = el('cancelFriendsForm');
    const cancelProfileForm = el('cancelProfileForm');
    const friendsForm = el('friendsForm');
    const profileForm = el('profileForm');
    const searchInput = el('searchInput');
    const filterCountry = el('filterCountry');
    const filterCircle = el('filterCircle');
    const searchBtn = el('searchBtn');

    // actions
    function showCircleForm(){
      if (friendsFormWrap) friendsFormWrap.style.display = 'block';
      if (profileFormWrap) profileFormWrap.style.display = 'none';
      if (friendsForm) resetForm(friendsForm);
      const name = el('circleName'); if(name) { name.focus(); name.scrollIntoView({behavior:'smooth', block:'center'}); }
    }
    function showProfileForm(){
      if (profileFormWrap) profileFormWrap.style.display = 'block';
      if (friendsFormWrap) friendsFormWrap.style.display = 'none';
      if (profileForm) resetForm(profileForm);
      const name = el('fullname'); if(name) { name.focus(); name.scrollIntoView({behavior:'smooth', block:'center'}); }
    }
    function hideCircleForm(){ if(friendsFormWrap) friendsFormWrap.style.display = 'none'; }
    function hideProfileForm(){ if(profileFormWrap) profileFormWrap.style.display = 'none'; }

    // wire buttons (only once each)
    safeAddEventOnce(openNewCircle, 'click', function(ev){ ev.preventDefault(); showCircleForm(); }, 'openNewCircle_click');
    safeAddEventOnce(openNewProfile, 'click', function(ev){ ev.preventDefault(); showProfileForm(); }, 'openNewProfile_click');
    safeAddEventOnce(cancelFriendsForm, 'click', function(ev){ ev.preventDefault(); hideCircleForm(); }, 'cancelFriends_click');
    safeAddEventOnce(cancelProfileForm, 'click', function(ev){ ev.preventDefault(); hideProfileForm(); }, 'cancelProfile_click');

    // When forms are submitted, let them submit normally (server-side). But optionally disable double-submit:
    if (friendsForm) safeAddEventOnce(friendsForm, 'submit', function(e){
      const btn = friendsForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
    }, 'friendsForm_submit');

    if (profileForm) safeAddEventOnce(profileForm, 'submit', function(e){
      const btn = profileForm.querySelector('button[type="submit"]');
      if (btn) btn.disabled = true;
    }, 'profileForm_submit');

    // Enter on searchInput: default GET submit will happen; nothing heavy here
    if (searchInput) {
      safeAddEventOnce(searchInput, 'keydown', function(e){
        if (e.key === 'Enter') {
          // allow default GET submission (no JS needed)
        }
      }, 'searchInput_keydown');
    }

    // when filterCircle changes, submit the nearest search form
    if (filterCircle) {
      safeAddEventOnce(filterCircle, 'change', function(){
        const form = filterCircle.closest('form');
        if (form) form.submit();
      }, 'filterCircle_change');
    }

    // optional: wire search button to submit nearest form (safe)
    if (searchBtn) {
      safeAddEventOnce(searchBtn, 'click', function(ev){
        ev.preventDefault();
        const form = searchBtn.closest('form');
        if (form) form.submit();
      }, 'searchBtn_click');
    }

    // focus search input if visible
    if (searchInput && isVisible(searchInput)) try { searchInput.focus(); } catch(e){}

    // nice: keyboard shortcut to open profile form (press 'n' when friends page focused) — optional helpful feature
    safeAddEventOnce(friendsRoot, 'keydown', function(e){
      if (e.key === 'n' && !e.ctrlKey && !e.metaKey && !e.altKey) {
        // open add profile
        showProfileForm();
      }
    }, 'friendsRoot_shortcut_n');

    // Allow clicking on circles list items to filter (if list items have data-circle attribute)
    const circlesListSmall = document.getElementById('circlesListSmall');
    if (circlesListSmall) {
      safeAddEventOnce(circlesListSmall, 'click', function(ev){
        const target = ev.target.closest('[data-circle-id]');
        if (!target) return;
        ev.preventDefault();
        const id = target.getAttribute('data-circle-id');
        const sel = el('filterCircle');
        if (sel) { sel.value = id; const form = sel.closest('form'); if (form) form.submit(); }
      }, 'circlesListSmall_click');
    }
  }

  // Expose init function globally
  window.initFriendsPage = function(){
    try {
      initFriendsUI();
    } catch(err){
      console.error('initFriendsPage error', err);
    }
  };

  // Auto-init logic:
  // 1) If #friends already present and visible -> init
  // 2) If #friends present but hidden -> observe attribute/style changes and init when visible
  // 3) If #friends not in DOM -> observe DOM for insertion and then observe visibility
  (function autoInit(){
    const body = document.body;
    if(!body) return;

    // helper to observe visibility changes on the element
    function observeVisibility(target){
      if(!target) return;
      // if already visible, init now
      if (isVisible(target)) {
        window.initFriendsPage();
      }
      // observe attribute changes (style/class) to detect show/hide
      const mo = new MutationObserver(function(){
        if (isVisible(target)) {
          window.initFriendsPage();
        }
      });
      mo.observe(target, { attributes: true, attributeFilter: ['style', 'class'] });
      // also observe subtree in case children added later
      const mo2 = new MutationObserver(function(){
        if (isVisible(target)) window.initFriendsPage();
      });
      mo2.observe(target, { childList: true, subtree: true });
    }

    // case 1 & 2: element exists now
    const existing = el('friends');
    if (existing) {
      observeVisibility(existing);
      // initial attempt
      if (isVisible(existing)) window.initFriendsPage();
      return;
    }

    // case 3: element might be injected later - observe body for additions
    const bodyObserver = new MutationObserver(function(muts, obs){
      for (const m of muts) {
        if (m.addedNodes && m.addedNodes.length) {
          for (const n of m.addedNodes) {
            if (n.nodeType === 1) {
              // if the fragment itself added
              if (n.id === 'friends') {
                observeVisibility(n);
                if (isVisible(n)) window.initFriendsPage();
                obs.disconnect();
                return;
              }
              // or check descendants
              const found = n.querySelector && n.querySelector('#friends');
              if (found) {
                observeVisibility(found);
                if (isVisible(found)) window.initFriendsPage();
                obs.disconnect();
                return;
              }
            }
          }
        }
      }
    });
    bodyObserver.observe(body, { childList: true, subtree: true });
  })();

})();

// if server requested edit (page loaded with ?edit_profile=ID), auto-open form
try {
  const url = new URL(window.location.href);
  if (url.searchParams.has('edit_profile')) {
    // show profile form and focus
    showProfileForm();
  }
} catch(e){}




(function(){
  function el(id){ return document.getElementById(id); }
  var openNewCircle = document.getElementById('openNewCircle');
  var openNewProfile = document.getElementById('openNewProfile');
  var friendsFormWrap = document.getElementById('friendsFormWrap');
  var profileFormWrap = document.getElementById('profileFormWrap');
  var cancelFriendsForm = document.getElementById('cancelFriendsForm');
  var cancelProfileForm = document.getElementById('cancelProfileForm');

  if (openNewCircle) openNewCircle.addEventListener('click', function(){ friendsFormWrap.style.display='block'; profileFormWrap.style.display='none'; });
  if (openNewProfile) openNewProfile.addEventListener('click', function(){ profileFormWrap.style.display='block'; friendsFormWrap.style.display='none'; });
  if (cancelFriendsForm) cancelFriendsForm.addEventListener('click', function(){ friendsFormWrap.style.display='none'; });
  if (cancelProfileForm) cancelProfileForm.addEventListener('click', function(){ profileFormWrap.style.display='none'; });
})();



// Friends UI helpers for Dashboard.js — append or merge into your Dashboard.js
(function(){
  function el(id){ return document.getElementById(id); }
  function safeAdd(elm, ev, fn){ if(elm) elm.addEventListener(ev, fn); }

  function initFriendsPage(){
    const openNewCircle = el('openNewCircle');
    const openNewProfile = el('openNewProfile');
    const friendsFormWrap = el('friendsFormWrap');
    const profileFormWrap = el('profileFormWrap');
    const cancelFriendsForm = el('cancelFriendsForm');
    const cancelProfileForm = el('cancelProfileForm');
    const searchInput = el('searchInput');

    safeAdd(openNewCircle,'click', function(e){ e.preventDefault(); if(friendsFormWrap) friendsFormWrap.style.display='block'; if(profileFormWrap) profileFormWrap.style.display='none'; const n = document.getElementById('circleName'); if(n) n.focus(); });
    safeAdd(openNewProfile,'click', function(e){ e.preventDefault(); if(profileFormWrap) profileFormWrap.style.display='block'; if(friendsFormWrap) friendsFormWrap.style.display='none'; const n = document.getElementById('fullname'); if(n) n.focus(); });
    safeAdd(cancelFriendsForm,'click', function(){ if(friendsFormWrap) friendsFormWrap.style.display='none'; });
    safeAdd(cancelProfileForm,'click', function(){ if(profileFormWrap) profileFormWrap.style.display='none'; });

    if (searchInput) searchInput.addEventListener('keydown', function(e){ if(e.key === 'Enter'){ /* default form submit will handle */ }});
  }

  // auto init when DOM ready
  if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initFriendsPage);
  else initFriendsPage();

  // expose if needed
  window.initFriendsPage = initFriendsPage;
})();



function showPage(pageId, event = null) {
  if (!pageId) return;
  // hide all pages
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  // show only requested
  const target = document.getElementById(pageId);
  if (target) target.classList.add('active');

  // update sidebar active state (works with data-page or href="#id")
  document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
  let link = document.querySelector(`.nav-link[data-page="${pageId}"]`) || document.querySelector(`.nav-link[href*="#${pageId}"]`);
  if (link) link.classList.add('active');

  // save last page
  try { localStorage.setItem('lastSidebarPage', pageId); } catch(e){}
}


  // PROFILE helpers - preview, char count and basic validation
document.addEventListener('DOMContentLoaded', () => {
  // preview image
  const fileInput = document.getElementById('profilePicInput');
  const preview = document.getElementById('avatarPreview');
  if (fileInput && preview) {
    fileInput.addEventListener('change', (e) => {
      const f = e.target.files && e.target.files[0];
      if (!f) return;
      if (!f.type.startsWith('image/')) {
        alert('Please select an image file (JPG/PNG).');
        fileInput.value = '';
        return;
      }
      if (f.size > 2 * 1024 * 1024) {
        alert('Image too large. Max 2MB.');
        fileInput.value = '';
        return;
      }
      const reader = new FileReader();
      reader.onload = (ev) => preview.src = ev.target.result;
      reader.readAsDataURL(f);
    });
  }

  // bio char count
  const bio = document.getElementById('bioField');
  const bioCount = document.getElementById('bioCount');
  const MAX_BIO = 250;
  if (bio && bioCount) {
    const update = () => {
      const len = bio.value.length;
      bioCount.textContent = `${len}/${MAX_BIO}`;
      bioCount.style.color = len > MAX_BIO ? 'crimson' : '#9ca3af';
    };
    update();
    bio.addEventListener('input', update);
  }

  // basic client validation before submit
  const form = document.getElementById('profileForm');
  if (form) {
    form.addEventListener('submit', (e) => {
      const name = document.getElementById('fullName');
      const email = document.getElementById('emailField');
      if (!name.value.trim()) { alert('Please enter your full name.'); name.focus(); e.preventDefault(); return; }
      if (!email.value.trim()) { alert('Please enter email.'); email.focus(); e.preventDefault(); return; }
      if (bio && bio.value.length > MAX_BIO) { alert('Bio is too long. Please shorten it.'); bio.focus(); e.preventDefault(); return; }
      // allow server to handle the rest
    });
  }
});

// Optional: small showPage helper if your sidebar uses data-page attributes
function showPage(pageId) {
  if (!pageId) return;
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const target = document.getElementById(pageId);
  if (target) target.classList.add('active');
  // update sidebar state
  document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
  const link = document.querySelector(`.nav-link[data-page="${pageId}"]`) || document.querySelector(`.nav-link[href*="#${pageId}"]`);
  if (link) link.classList.add('active');
  try { localStorage.setItem('lastSidebarPage', pageId); } catch(e){}
}

// Restore last page on load (keep this if you want)
document.addEventListener('DOMContentLoaded', () => {
  const last = localStorage.getItem('lastSidebarPage') || 'dashboard';
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  const el = document.getElementById(last) || document.getElementById('dashboard') || document.querySelector('.page');
  if (el) el.classList.add('active');
});



// ==========================
// Charts Initialization
// ==========================

// assets/js/dashboard-extended.js
// Updated dashboard script — fetches counts (optional), renders charts, updates UI.
// Requires Chart.js to be loaded BEFORE this script.
// Endpoint: counts.php (adjust ENDPOINT if needed)
// assets/AdminDashboard/js/dashboard.js
// Dashboard behaviour: charts, counts, recent list, clickable shortcuts.
// Requires Chart.js to be loaded before this file.

(function(){
  'use strict';

  const ENDPOINT = '/counts.php'; // adjust path if your counts API is different; can be relative.
  const POLL_INTERVAL = 20000;

  const FALLBACK = {
    summary: { alumni:1240, new_today:12, upcoming_events:8, next_event:'Job Fair 2025', jobs:5, open_jobs:3, donors:32, donation_month:420 },
    alumni_by_year: { labels:['2019','2020','2021','2022','2023','2024'], data:[40,80,140,260,420,300] },
    event_participation: { labels:['Workshops','Seminars','Meetups','Webinars'], data:[320,180,120,60] },
    recent: [
      { text:'3 new alumni approved today', type:'success', ts:'2025-08-28 09:12' },
      { text:'Announcement posted for “Job Fair 2025”', type:'info', ts:'2025-08-27 17:34' }
    ],
    kpi: { feedback:24, feedback_trend:8, gallery:120, gallery_trend:15, profiles:42, profiles_trend:4, attendance:860, attendance_trend:6 },
    chat: { unread:4, active:7 }
  };

  function $(id){ return document.getElementById(id); }
  function safeText(id, txt){ const el=$(id); if(el) el.textContent = txt ?? ''; }
  function escapeHtml(s){ if(s==null) return ''; return String(s).replace(/[&<>"'`=\/]/g, ch => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'}[ch])); }

  function animateNumber(el, to, duration=700){
    if(!el) return;
    const from = Number(el.textContent.replace(/[,\s]/g,'')) || 0;
    const start = performance.now();
    (function step(now){
      const t = Math.min((now - start)/duration, 1);
      const ease = 1 - Math.pow(1 - t, 3);
      const val = Math.round(from + (to - from) * ease);
      el.textContent = val.toLocaleString();
      if(t < 1) requestAnimationFrame(step);
    })(start);
  }

  // Charts
  let alumniChart = null, eventChart = null, lastKey = '';

  function renderCharts(data){
    if(typeof Chart === 'undefined') return;
    const key = JSON.stringify({a:data.alumni_by_year, e:data.event_participation});
    if(key === lastKey) return;
    lastKey = key;

    // alumni bar
    const aEl = $('alumniChart');
    if(aEl){
      if(alumniChart){ alumniChart.destroy(); alumniChart = null; }
      const labels = (data.alumni_by_year && data.alumni_by_year.labels) || FALLBACK.alumni_by_year.labels;
      const d = (data.alumni_by_year && data.alumni_by_year.data) || FALLBACK.alumni_by_year.data;
      alumniChart = new Chart(aEl.getContext('2d'), {
        type:'bar',
        data: { labels, datasets:[{ label:'Alumni', data: d, backgroundColor:'#0b63ff', borderRadius:6 }]},
        options: { responsive:true, maintainAspectRatio:false, plugins:{legend:{display:false}} }
      });
    }

    // event doughnut
    const eEl = $('eventChart');
    if(eEl){
      if(eventChart){ eventChart.destroy(); eventChart = null; }
      const labels = (data.event_participation && data.event_participation.labels) || FALLBACK.event_participation.labels;
      const d = (data.event_participation && data.event_participation.data) || FALLBACK.event_participation.data;
      eventChart = new Chart(eEl.getContext('2d'), {
        type:'doughnut',
        data: { labels, datasets:[{ data: d, backgroundColor:['#0b63ff','#06b6d4','#f59e0b','#ef4444'] }]},
        options: { responsive:true, maintainAspectRatio:false, cutout:'60%', plugins:{legend:{position:'bottom'}} }
      });
    }
  }

  function populateUI(data){
    const S = data.summary || FALLBACK.summary;
    animateNumber($('alumniCount'), S.alumni || 0);
    animateNumber($('alumniNew'), S.new_today || 0);
    animateNumber($('eventsCount'), S.upcoming_events || 0);
    safeText('nextEvent', S.next_event || '—');
    animateNumber($('jobsCount'), S.jobs || 0);
    animateNumber($('openJobs'), S.open_jobs || 0);
    animateNumber($('donorsCount'), S.donors || 0);
    animateNumber($('donationMonth'), S.donation_month || 0);

    const K = data.kpi || FALLBACK.kpi;
    safeText('feedbackCount', K.feedback ?? 0);
    safeText('feedbackTrend', (K.feedback_trend!=null? (K.feedback_trend>0?'+':'')+K.feedback_trend+'%':'0%'));
    safeText('galleryCount', K.gallery ?? 0);
    safeText('galleryTrend', (K.gallery_trend!=null? (K.gallery_trend>0?'+':'')+K.gallery_trend+'%':'0%'));
    safeText('profileCount', K.profiles ?? 0);
    safeText('profileTrend', (K.profiles_trend!=null? (K.profiles_trend>0?'+':'')+K.profiles_trend+'%':'0%'));
    safeText('attendanceCount', K.attendance ?? 0);
    safeText('attendanceTrend', (K.attendance_trend!=null? (K.attendance_trend>0?'+':'')+K.attendance_trend+'%':'0%'));

    const C = data.chat || FALLBACK.chat;
    safeText('chatUnread', C.unread ?? 0);
    safeText('chatActive', C.active ?? 0);

    // recent
    const recentList = $('recentList');
    if(recentList){
      recentList.innerHTML = '';
      const items = Array.isArray(data.recent) && data.recent.length ? data.recent : [];
      if(items.length===0){ recentList.innerHTML = '<li class="muted">No recent activities</li>'; }
      else {
        items.forEach(it=>{
          const color = it.type === 'success' ? '#10b981' : (it.type === 'warning' ? '#f59e0b' : '#60a5fa');
          const li = document.createElement('li');
          li.innerHTML = `<div class="dot" style="background:${color}"></div>
                          <div><div>${escapeHtml(it.text)}</div>
                          <div class="muted" style="font-size:12px;margin-top:6px">${escapeHtml(it.ts||'')}</div></div>`;
          recentList.appendChild(li);
        });
      }
    }

    renderCharts(data);
  }

  async function fetchCounts(){
    if(window.SERVER_DATA && typeof window.SERVER_DATA === 'object'){ populateUI(window.SERVER_DATA); return; }
    try{
      const resp = await fetch(ENDPOINT, { cache:'no-store' });
      if(!resp.ok) throw new Error('Network status ' + resp.status);
      const json = await resp.json();
      if(!json || typeof json !== 'object') throw new Error('Invalid JSON');
      populateUI(json);
    } catch(e){
      // fallback demo
      console.warn('counts fetch failed, using fallback', e);
      populateUI(FALLBACK);
    }
  }

  function bindClicks(){
    document.querySelectorAll('.stat-card, .shortcut').forEach(el=>{
      el.setAttribute('tabindex', el.getAttribute('tabindex')||'0');
      const activate = ev => {
        const target = el.getAttribute('data-target');
        if(!target) return;
        if(typeof window.showPage === 'function'){
          try { window.showPage(target, ev); } catch(err){ location.hash = '#'+target; }
        } else { location.hash = '#'+target; }
      };
      el.addEventListener('click', activate);
      el.addEventListener('keydown', e => { if(e.key==='Enter' || e.key===' ') { e.preventDefault(); activate(e); }});
    });
  }

  function init(){
    bindClicks();
    fetchCounts();
    setInterval(fetchCounts, POLL_INTERVAL);
    // re-render charts on resize throttled
    let t=0;
    window.addEventListener('resize', ()=> {
      clearTimeout(t);
      t = setTimeout(()=>{ // reset key to force chart re-render
        try{ if(alumniChart) alumniChart.resize(); if(eventChart) eventChart.resize(); }catch(e){}
      },300);
    });
  }

  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded', init); else init();

})();
