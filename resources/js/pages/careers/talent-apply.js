/**
 * Careers Page - General Talent Application Controller
 *
 * Handles:
 * - Interactive area-of-interest selection that dynamically updates the mailto subject & body
 * - One-click copy email button with visual confirmation
 */

export function initTalentApply() {
    const container = document.getElementById('careers-apply');
    if (!container) return;

    const areaButtons = container.querySelectorAll('.career-area-btn');
    const mailtoBtn = document.getElementById('careers-mailto-btn');
    const selectedBadge = document.getElementById('careers-selected-area');
    const copyBtn = document.getElementById('careers-copy-email');
    const copyLabel = document.getElementById('careers-copy-label');

    const baseEmail = container.dataset.email || 'artenu@artha.co.id';
    const subjectPrefix = container.dataset.subjectPrefix || 'General Career Application — Artenu';
    const bodyTemplate = container.dataset.bodyTemplate || '';

    function updateMailto(areaTitle) {
        if (!mailtoBtn) return;

        const subject = areaTitle
            ? `${subjectPrefix} (${areaTitle})`
            : subjectPrefix;

        const body = bodyTemplate.replace(':area', areaTitle || '-');
        const params = new URLSearchParams({
            subject,
            body,
        });

        // URLSearchParams uses '+' for spaces; replace with '%20' for universal mailto client compatibility
        mailtoBtn.href = `mailto:${baseEmail}?${params.toString().replace(/\+/g, '%20')}`;
    }

    areaButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const isAlreadySelected = btn.getAttribute('aria-pressed') === 'true';
            const areaTitle = btn.dataset.areaTitle || '';

            // Reset all buttons
            areaButtons.forEach((b) => {
                b.setAttribute('aria-pressed', 'false');
                b.classList.remove('border-[#00296B]', 'bg-[#00296B]/[0.04]', 'ring-2', 'ring-[#00296B]/15');
                b.classList.add('border-slate-200/90', 'bg-white');
                const numBadge = b.querySelector('.area-num-badge');
                if (numBadge) {
                    numBadge.classList.remove('bg-[#00296B]', 'text-white');
                    numBadge.classList.add('bg-slate-100', 'text-[#00296B]');
                }
            });

            if (isAlreadySelected) {
                // Deselect to keep general
                if (selectedBadge) selectedBadge.classList.add('hidden');
                updateMailto('');
                return;
            }

            // Activate clicked button
            btn.setAttribute('aria-pressed', 'true');
            btn.classList.remove('border-slate-200/90', 'bg-white');
            btn.classList.add('border-[#00296B]', 'bg-[#00296B]/[0.04]', 'ring-2', 'ring-[#00296B]/15');
            const numBadge = btn.querySelector('.area-num-badge');
            if (numBadge) {
                numBadge.classList.remove('bg-slate-100', 'text-[#00296B]');
                numBadge.classList.add('bg-[#00296B]', 'text-white');
            }

            if (selectedBadge) {
                selectedBadge.textContent = areaTitle;
                selectedBadge.classList.remove('hidden');
            }

            updateMailto(areaTitle);
        });
    });

    if (copyBtn && copyLabel) {
        const defaultText = copyLabel.textContent;
        const copiedText = copyBtn.dataset.copiedText || 'Copied!';
        let resetTimer = null;

        copyBtn.addEventListener('click', async () => {
            try {
                await navigator.clipboard.writeText(baseEmail);
                copyLabel.textContent = copiedText;
                copyBtn.classList.add('border-emerald-400/60', 'bg-emerald-500/15', 'text-emerald-200');
                clearTimeout(resetTimer);
                resetTimer = setTimeout(() => {
                    copyLabel.textContent = defaultText;
                    copyBtn.classList.remove('border-emerald-400/60', 'bg-emerald-500/15', 'text-emerald-200');
                }, 2000);
            } catch {
                // Fallback: open mailto if clipboard is blocked
                if (mailtoBtn) mailtoBtn.click();
            }
        });
    }
}

export default initTalentApply;
