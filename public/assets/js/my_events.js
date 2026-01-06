const container = document.getElementById("myEventsContainer");

async function loadMyEvents() {
    const res = await fetch("../api/events.php?action=my");
    const events = await res.json();

    container.innerHTML = "";

    if (events.length === 0) {
        container.innerHTML = `
            <p class="text-center">
                Vous n’êtes inscrit à aucun événement pour le moment.
            </p>
        `;
        return;
    }

    events.forEach(event => {
        container.innerHTML += `
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="${event.image}" class="card-img-top" alt="">
                    <div class="card-body">
                        <h5 class="card-title">${event.nom}</h5>
                        <p><i class="fa fa-map-marker-alt"></i> ${event.lieu}</p>
                        <p><i class="fa fa-calendar-alt"></i> ${event.date_event}</p>
                    </div>
                </div>
            </div>
        `;
    });
}

loadMyEvents();
