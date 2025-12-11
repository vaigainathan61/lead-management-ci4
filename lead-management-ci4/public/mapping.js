document.getElementById("loadBtn").addEventListener("click", loadData);

function loadData() {
    fetch("/api/crops")
        .then(response => response.json())
        .then(data => {
            const tbody = document.querySelector("#cropTable tbody");
            tbody.innerHTML = "";

            data.forEach(row => {
                const tr = document.createElement("tr");
                tr.innerHTML = `
                    <td>${row.crop_name}</td>
                    <td>${row.soil_type}</td>
                    <td>${row.ph_min} - ${row.ph_max}</td>
                    <td>${row.rainfall_min} - ${row.rainfall_max}</td>
                `;
                tbody.appendChild(tr);
            });
        })
        .catch(err => console.error("Error loading data:", err));
}
