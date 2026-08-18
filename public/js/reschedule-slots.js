document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".reschedule-form").forEach((form) => {
        const dateInput = form.querySelector('input[name="date"]');
        const timeSelect = form.querySelector('select[name="time"]');
        const timesUrl = form.dataset.timesUrl;

        if (!dateInput || !timeSelect || !timesUrl) return;

        const setMessage = (message) => {
            timeSelect.replaceChildren(new Option(message, ""));
            timeSelect.disabled = true;
        };

        const loadTimes = async () => {
            if (!dateInput.value) {
                setMessage("Choose a date first");
                return;
            }

            setMessage("Loading available times…");

            try {
                const response = await fetch(
                    `${timesUrl}?date=${encodeURIComponent(dateInput.value)}`,
                    {
                        headers: { Accept: "application/json" },
                    },
                );

                if (!response.ok) throw new Error("Unable to load times");

                const { times } = await response.json();
                timeSelect.replaceChildren(
                    new Option(
                        times.length ? "Choose a time" : "No times available",
                        "",
                    ),
                );

                times.forEach((time) => timeSelect.add(new Option(time, time)));
                timeSelect.disabled = times.length === 0;
            } catch {
                setMessage("Unable to load times. Please try another date.");
            }
        };

        dateInput.addEventListener("change", loadTimes);
        loadTimes();
    });
});
