document.addEventListener("DOMContentLoaded", function () {
    const logModal = document.getElementById("logModal");
    const oldDataEl = document.getElementById("modal-old-data");
    const newDataEl = document.getElementById("modal-new-data");

    logModal.addEventListener("show.bs.modal", function (event) {
        const button = event.relatedTarget;
        const oldData = button.getAttribute("data-old") || "No old data";
        const newData = button.getAttribute("data-new") || "No new data";

        oldDataEl.textContent = "";
        newDataEl.textContent = "";

        function formatJsonData(data) {
            let formatted = "";

            try {
                const obj = JSON.parse(data);

                if (obj.id || obj.customer_name) {
                    formatted += `ID: ${obj.id ?? "-"}\n`;
                    formatted += `Customer Name: ${obj.customer_name ?? "-"}\n`;
                    formatted += "---------------------------\n";
                }

                for (const key in obj) {
                    if (obj.hasOwnProperty(key) && key !== "id" && key !== "customer_name") {
                        formatted += `${key}: ${obj[key]}\n`;
                    }
                }
            } catch (e) {
                formatted = data.replace(/[{}"]/g, "").replace(/,/g, "\n");
            }

            return formatted.trim();
        }

        oldDataEl.textContent = formatJsonData(oldData);
        newDataEl.textContent = formatJsonData(newData);
    });
});
