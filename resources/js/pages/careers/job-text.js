/**
 * Careers Page - Formats the job text HR pastes into ASS
 *
 * It often carries its own bullets ("• Topic: explanation"): those are dropped, consecutive
 * bullet lines become one real list, and the topic is shown in bold.
 */

const BULLET = /^(?:[•·●○◦▪‣]\s*|[-–—*]\s+)/;
const TOPIC = /^([^:.]{2,60}):\s+(\S.*)$/;

// Values come from another system: only text nodes, never innerHTML.
export function renderList(lines) {
    const list = document.createElement("ul");
    list.className = "list-disc space-y-3 pl-5 marker:text-[#00296B]";
    list.append(...lines.map(renderItem));
    return list;
}

export function renderDescription(description) {
    const blocks = [];
    let bullets = [];
    const flush = () => {
        if (bullets.length) blocks.push(renderList(bullets));
        bullets = [];
    };

    for (const line of description.split("\n").map((value) => value.trim())) {
        if (!line) continue;
        if (BULLET.test(line)) {
            bullets.push(line);
            continue;
        }
        flush();
        const paragraph = document.createElement("p");
        paragraph.textContent = line;
        blocks.push(paragraph);
    }
    flush();
    return blocks;
}

function renderItem(line) {
    const item = document.createElement("li");
    item.className = "pl-1";
    const text = line.trim().replace(BULLET, "");
    const match = text.match(TOPIC);
    if (match) {
        const topic = document.createElement("strong");
        topic.className = "font-bold text-slate-900";
        topic.textContent = `${match[1]}: `;
        item.append(topic, match[2]);
    } else {
        item.append(text);
    }
    return item;
}
