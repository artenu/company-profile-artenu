/**
 * Careers Page - Job openings published in ASS (the HR system)
 *
 * The section stays hidden without VITE_CAREERS_API_URL, without openings, or when ASS
 * can't be reached; the general application below it always works.
 */

const API_URL = import.meta.env.VITE_CAREERS_API_URL?.trim().replace(/\/+$/, "");

export async function initOpenings() {
    const section = document.getElementById("careers-openings");
    if (!section || !API_URL) return;

    try {
        const response = await fetch(`${API_URL}/api/public/careers?site=artenu`);
        if (!response.ok) throw new Error(`Careers API answered ${response.status}`);
        const { items } = await response.json();
        if (!items.length) return;

        const template = section.querySelector("template");
        section
            .querySelector("[data-openings]")
            .replaceChildren(...items.map((item) => renderOpening(template, section.dataset, item)));
        section.classList.remove("hidden");
    } catch (error) {
        console.error(error);
    }
}

// Values come from another system: only textContent, never innerHTML.
function renderOpening(template, text, item) {
    const card = template.content.cloneNode(true);
    const field = (name) => card.querySelector(`[data-field="${name}"]`);

    field("company").textContent = item.company;
    field("title").textContent = item.title;
    field("meta").textContent =
        `${item.location} · ${item.employment_type === "permanent" ? text.permanent : text.contract}`;
    field("description").textContent = item.description;

    if (item.closes_on) {
        const locale = document.documentElement.lang.startsWith("id") ? "id-ID" : "en-GB";
        const date = new Intl.DateTimeFormat(locale, { dateStyle: "long", timeZone: "UTC" }).format(
            new Date(item.closes_on)
        );
        field("closes").textContent = `${text.closes} ${date}`;
    } else {
        field("closes").remove();
    }

    if (item.requirements.length) {
        field("requirements").replaceChildren(
            ...item.requirements.map((requirement) => {
                const li = document.createElement("li");
                li.textContent = requirement;
                return li;
            })
        );
    } else {
        field("requirements-block").remove();
    }

    // mailto: only offers installed apps, so people who use Gmail in the browser get their own link.
    const to = encodeURIComponent(item.apply_email);
    const subject = encodeURIComponent(`${text.subject}: ${item.title}`);
    field("email").textContent = item.apply_email;
    field("apply-gmail").href = `https://mail.google.com/mail/?view=cm&fs=1&to=${to}&su=${subject}`;
    field("apply").href = `mailto:${item.apply_email}?subject=${subject}`;
    return card;
}

export default initOpenings;
