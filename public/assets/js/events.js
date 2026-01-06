const container = document.getElementById("eventsContainer");
const searchInput = document.getElementById("searchInput");

async function loadEvents(search = "") {
    const res = await fetch(`../api/events.php?search=${encodeURIComponent(search)}`);
    const events = await res.json();

    container.innerHTML = "";

    if (events.length === 0) {
        container.innerHTML = `<p class="text-center">Aucun événement trouvé.</p>`;
        return;
    }

    events.forEach(event => {
        container.innerHTML += `
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="${event.image}" class="card-img-top">
                    <div class="card-body">
                        <h5 class="card-title">${event.nom}</h5>
                        <p class="card-text">${event.description}</p>
                        <p><i class="fa fa-map-marker-alt"></i> ${event.lieu}</p>
                        <p><i class="fa fa-calendar-alt"></i> ${event.date_event}</p>
                        <button class="btn btn-primary" onclick="registerEvent(${event.id})">
                        S'inscrire
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
}

// Live search
searchInput.addEventListener("input", () => {
    loadEvents(searchInput.value);
});

// Initial load
loadEvents();

async function registerEvent(eventId) {
    const formData = new FormData();
    formData.append("event_id", eventId);

    const res = await fetch("../api/inscriptions.php", {
        method: "POST",
        body: formData
    });

    const data = await res.json();

    if (data.success) {
        alert("Inscription réussie !");
    } else {
        alert(data.message);
    }
}

