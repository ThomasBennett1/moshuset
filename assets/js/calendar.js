document.addEventListener("DOMContentLoaded", () => {

    const calendar = document.getElementById("event-calendar");

    if (!calendar) return;

    const events = JSON.parse(calendar.dataset.events || "[]");

    const monthTitle = document.getElementById("calendar-month");
    const calendarDays = document.getElementById("calendar-days");
    const eventList = document.getElementById("calendar-events");
    const prevButton = document.getElementById("calendar-prev");
    const nextButton = document.getElementById("calendar-next");
    const resetButton = document.getElementById("calendar-reset");

    const months = [
        "Januar", "Februar", "Marts", "April",
        "Maj", "Juni", "Juli", "August",
        "September", "Oktober", "November", "December"
    ];

    const weekdays = [
        "SØN", "MAN", "TIR", "ONS", "TOR", "FRE", "LØR"
    ];

    const today = new Date();

    let currentMonth = today.getMonth();
    let currentYear = today.getFullYear();
    let selectedDate = null;

    // Format dates as YYYY-MM-DD
    function formatDate(year, month, day) {
        return `${year}-${String(month + 1).padStart(2, "0")}-${String(day).padStart(2, "0")}`;
    }

    const todayDate = formatDate(
        today.getFullYear(),
        today.getMonth(),
        today.getDate()
    );

    // Only show upcoming events
    const upcomingEvents = events.filter(
        event => event.date && event.date >= todayDate
    );

    // Safely display text from WordPress
    function escapeHTML(value) {
        const element = document.createElement("div");
        element.textContent = value ?? "";
        return element.innerHTML;
    }

    // Generate calendar
    function renderCalendar() {

        monthTitle.textContent = `${months[currentMonth]} ${currentYear}`;

        calendarDays.innerHTML = "";

        const firstDay = new Date(currentYear, currentMonth, 1);
        const offset = (firstDay.getDay() + 6) % 7;

        const daysInMonth = new Date(
            currentYear, currentMonth + 1, 0
        ).getDate();

        const previousMonthDays = new Date(
            currentYear, currentMonth, 0
        ).getDate();

        const totalCells = Math.ceil(
            (offset + daysInMonth) / 7
        ) * 7;

        for (let i = 0; i < totalCells; i++) {

            const day = i - offset + 1;

            const cell = document.createElement("div");

            cell.className = "flex items-center justify-center";

            // Dates outside the current month
            if (day < 1 || day > daysInMonth) {

                const outsideDay = day < 1
                    ? previousMonthDays + day
                    : day - daysInMonth;

                cell.innerHTML = `
                    <span class="w-9 h-9 flex items-center justify-center text-sm text-gray-400">
                        ${outsideDay}
                    </span>
                `;

                calendarDays.appendChild(cell);

                continue;
            }

            const date = formatDate(
                currentYear, currentMonth, day
            );

            const dayEvents = upcomingEvents.filter(
                event => event.date === date
            );

            const hasWorkshop = dayEvents.some(
                event => event.type === "workshop"
            );

            const hasMesse = dayEvents.some(
                event => event.type === "messe"
            );

            const button = document.createElement("button");

            button.type = "button";
            button.textContent = day;

            button.className = `
                w-9 h-9 flex items-center justify-center
                rounded-full text-sm transition-colors
            `;

            if (hasWorkshop && hasMesse) {

                button.classList.add(
                    "bg-[#29491B]", "text-white",
                    "font-bold", "cursor-pointer",
                    "ring-2", "ring-[#C5D49A]"
                );

            } else if (hasWorkshop) {

                button.classList.add(
                    "bg-[#29491B]", "text-white",
                    "font-bold", "cursor-pointer"
                );

            } else if (hasMesse) {

                button.classList.add(
                    "bg-[#C5D49A]", "text-moss-green",
                    "font-bold", "cursor-pointer"
                );

            } else {

                button.classList.add("text-moss-green");
                button.disabled = true;

            }

            if (selectedDate === date) {

                button.classList.add(
                    "outline-2",
                    "outline-offset-2",
                    "outline-moss-green"
                );

            }

            if (dayEvents.length > 0) {

                button.setAttribute(
                    "aria-label",
                    `${day}. ${months[currentMonth]}: ${dayEvents.length} events`
                );

                button.setAttribute(
                    "aria-pressed",
                    String(selectedDate === date)
                );

                button.addEventListener("click", () => {

                    selectedDate = selectedDate === date
                        ? null
                        : date;

                    renderCalendar();
                    renderEvents();

                });

            }

            cell.appendChild(button);
            calendarDays.appendChild(cell);

        }

    }

    // Generate upcoming event cards
    function renderEvents() {

        eventList.innerHTML = "";
        eventList.scrollTop = 0;

        const filteredEvents = upcomingEvents
            .filter(event => {

                if (selectedDate) {
                    return event.date === selectedDate;
                }

                return true;

            })
            .sort((a, b) => {

                return a.date.localeCompare(b.date)
                    || String(a.start).localeCompare(String(b.start));

            });

        resetButton.classList.toggle(
            "hidden", !selectedDate
        );

        if (filteredEvents.length === 0) {

            eventList.innerHTML = `
                <div class="bg-[#FAF4ED] rounded-2xl p-8 text-center">
                    <p class="text-moss-green font-medium">
                        Ingen kommende events planlagt.
                    </p>
                    <p class="text-sm mt-2">
                        Hold øje med kalenderen for nye workshops og messer.
                    </p>
                </div>
            `;

            return;

        }

        filteredEvents.forEach(event => {

            const [year, month, day] = event.date
                .split("-")
                .map(Number);

            const date = new Date(year, month - 1, day);

            const weekday = weekdays[date.getDay()];

            const monthName = months[month - 1]
                .substring(0, 3)
                .toUpperCase();

            const isWorkshop = event.type === "workshop";

            const dateColour = isWorkshop
                ? "bg-[#29491B] text-white"
                : "bg-[#C5D49A] text-moss-green";

            const card = document.createElement("article");

            card.className = `
                bg-[#FAF4ED] rounded-2xl p-4
                flex items-center gap-4
            `;

            card.innerHTML = `

                <!-- Date -->
                <div class="${dateColour} shrink-0 rounded-xl w-[72px] py-3 flex flex-col items-center justify-center">

                    <span class="text-xs font-bold tracking-wider">
                        ${weekday}
                    </span>

                    <span class="text-3xl font-bold leading-tight">
                        ${day}
                    </span>

                    <span class="text-xs font-bold tracking-wider">
                        ${monthName}
                    </span>

                </div>

                <!-- Event information -->
                <div class="flex-1 min-w-0 border-l border-beige pl-4">

                    <h3 class="text-xl lg:text-2xl font-bold mb-3 break-words">
                        ${escapeHTML(event.title)}
                    </h3>

                    <div class="flex flex-wrap items-center gap-x-5 gap-y-3 text-sm">

                        <!-- Location -->
                        <div class="flex items-center gap-2">

                            <svg class="shrink-0 text-[#29491B]" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/>
                                <circle cx="12" cy="10" r="3"/>
                            </svg>

                            <span>
                                ${escapeHTML(event.location)}
                            </span>

                        </div>

                        <!-- Time -->
                        <div class="flex items-center gap-2">

                            <svg class="shrink-0 text-[#29491B]" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="9"/>
                                <path d="M12 7v5l3 2"/>
                            </svg>

                            <span>
                                ${escapeHTML(event.start)} – ${escapeHTML(event.end)}
                            </span>

                        </div>

                    </div>

                </div>

            `;

            eventList.appendChild(card);

        });

    }

    // Previous month
    prevButton.addEventListener("click", () => {

        currentMonth--;

        if (currentMonth < 0) {

            currentMonth = 11;
            currentYear--;

        }

        selectedDate = null;

        renderCalendar();
        renderEvents();

    });

    // Next month
    nextButton.addEventListener("click", () => {

        currentMonth++;

        if (currentMonth > 11) {

            currentMonth = 0;
            currentYear++;

        }

        selectedDate = null;

        renderCalendar();
        renderEvents();

    });

    // Reset selected date
    resetButton.addEventListener("click", () => {

        selectedDate = null;

        renderCalendar();
        renderEvents();

    });

    // Initial render
    renderCalendar();
    renderEvents();

});