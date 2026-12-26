const initThemeToggle = () => {
    const toggleButtons = document.querySelectorAll('[data-theme-toggle]');
    if (toggleButtons.length === 0) {
        return;
    }

    const syncAria = () => {
        const isDark = document.documentElement.classList.contains('dark');
        toggleButtons.forEach((button) => {
            button.setAttribute('aria-pressed', String(isDark));
            button.setAttribute('aria-label', isDark ? 'Switch to light theme' : 'Switch to dark theme');
        });
    };

    syncAria();

    toggleButtons.forEach((button) => {
        button.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            try {
                localStorage.setItem('theme', isDark ? 'dark' : 'light');
            } catch {
                // Storage may be unavailable in restricted browsing modes.
            }
            syncAria();
        });
    });
};

const initMobileNav = () => {
    const trigger = document.querySelector('[data-mobile-menu-trigger]');
    const panel = document.querySelector('[data-mobile-menu-panel]');
    if (!trigger || !panel) {
        return;
    }

    const setOpen = (open) => {
        panel.classList.toggle('hidden', !open);
        trigger.setAttribute('aria-expanded', String(open));
        trigger.querySelector('[data-icon-open]')?.classList.toggle('hidden', open);
        trigger.querySelector('[data-icon-close]')?.classList.toggle('hidden', !open);
    };

    trigger.addEventListener('click', () => {
        setOpen(panel.classList.contains('hidden'));
    });

    panel.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', () => setOpen(false));
    });
};

const initRevealObserver = () => {
    const items = document.querySelectorAll('.reveal');
    if (items.length === 0 || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        return;
    }

    document.documentElement.classList.add('reveal-ready');

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12, rootMargin: '0px 0px -32px 0px' },
    );

    items.forEach((item) => observer.observe(item));
};

const initActiveNav = () => {
    const links = Array.from(document.querySelectorAll('[data-nav-link]'));
    const sections = links
        .map((link) => document.querySelector(link.getAttribute('href')))
        .filter(Boolean);

    if (links.length === 0 || sections.length === 0) {
        return;
    }

    const setActive = (id) => {
        links.forEach((link) => {
            const active = link.getAttribute('href') === `#${id}`;
            link.classList.toggle('text-rose-600', active);
            link.classList.toggle('dark:text-rose-400', active);
            link.classList.toggle('text-zinc-600', !active);
            link.classList.toggle('dark:text-zinc-400', !active);
        });
    };

    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    setActive(entry.target.id);
                }
            });
        },
        { rootMargin: '-30% 0px -55% 0px' },
    );

    sections.forEach((section) => observer.observe(section));
};

const initFilterGroup = (groupName, attributeName, itemAttributeName) => {
    const buttons = document.querySelectorAll(`[data-filter-group="${groupName}"]`);
    const items = document.querySelectorAll(`[${itemAttributeName}]`);
    if (buttons.length === 0 || items.length === 0) {
        return;
    }

    const activeClasses = ['bg-zinc-900', 'text-white', 'border-zinc-900', 'dark:bg-white', 'dark:text-zinc-950', 'dark:border-white'];
    const inactiveClasses = ['bg-white/70', 'text-zinc-600', 'border-zinc-200', 'hover:border-zinc-400', 'dark:bg-white/5', 'dark:text-zinc-300', 'dark:border-white/10', 'dark:hover:border-white/25'];

    buttons.forEach((button) => {
        button.addEventListener('click', () => {
            const filter = button.getAttribute(attributeName) || 'all';

            buttons.forEach((btn) => {
                const isSelected = btn === button;
                btn.setAttribute('aria-pressed', String(isSelected));
                activeClasses.forEach((cls) => btn.classList.toggle(cls, isSelected));
                inactiveClasses.forEach((cls) => btn.classList.toggle(cls, !isSelected));
            });

            items.forEach((item) => {
                const values = (item.getAttribute(itemAttributeName) || '').split(/\s+/).filter(Boolean);
                const matches = filter === 'all' || values.includes(filter);
                item.classList.toggle('hidden', !matches);
            });
        });
    });
};

const initExperienceExpanders = () => {
    document.querySelectorAll('[data-exp-toggle]').forEach((button) => {
        const targetId = button.getAttribute('aria-controls');
        const list = targetId ? document.getElementById(targetId) : null;
        if (!list) {
            return;
        }

        const extraItems = list.querySelectorAll('[data-exp-extra]');
        const total = button.getAttribute('data-exp-total') || '';

        button.addEventListener('click', () => {
            const isExpanded = button.getAttribute('aria-expanded') === 'true';
            const nextExpanded = !isExpanded;
            button.setAttribute('aria-expanded', String(nextExpanded));
            extraItems.forEach((item) => item.classList.toggle('hidden', !nextExpanded));
            button.textContent = nextExpanded ? 'Show fewer highlights' : `Show all ${total} responsibilities`;
        });
    });
};

const initProjectModals = () => {
    document.querySelectorAll('[data-open-modal]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const modalId = trigger.getAttribute('data-open-modal');
            const dialog = modalId ? document.getElementById(modalId) : null;
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('dialog.project-modal').forEach((dialog) => {
        dialog.querySelectorAll('[data-close-modal]').forEach((btn) => {
            btn.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            const panel = dialog.querySelector('.modal-panel');
            if (panel && !panel.contains(event.target)) {
                dialog.close();
            }
        });
    });
};

const initCopyButtons = () => {
    let toastTimer = null;

    const showToast = (message) => {
        const toast = document.getElementById('portfolio-toast');
        if (!toast) {
            return;
        }
        toast.textContent = message;
        toast.classList.remove('opacity-0', 'translate-y-2', 'pointer-events-none');
        toast.classList.add('opacity-100', 'translate-y-0');

        if (toastTimer) {
            window.clearTimeout(toastTimer);
        }
        toastTimer = window.setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-2', 'pointer-events-none');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 2200);
    };

    document.querySelectorAll('[data-copy-text]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy-text');
            if (!value) {
                return;
            }

            try {
                await navigator.clipboard.writeText(value);
                showToast(`Copied: ${value}`);
            } catch {
                showToast(value);
            }
        });
    });
};

const initContactForm = () => {
    const form = document.querySelector('[data-mailto-form]');
    if (!form) {
        return;
    }

    form.addEventListener('submit', (event) => {
        event.preventDefault();
        const email = form.getAttribute('data-recipient') || '';
        const name = form.querySelector('[name="sender_name"]')?.value?.trim() || '';
        const senderEmail = form.querySelector('[name="sender_email"]')?.value?.trim() || '';
        const subjectInput = form.querySelector('[name="subject"]')?.value?.trim() || '';
        const message = form.querySelector('[name="message"]')?.value?.trim() || '';

        const subject = encodeURIComponent(subjectInput || `Portfolio Inquiry from ${name || 'Recruiter'}`);
        const bodyLines = [
            message,
            '',
            '---',
            name ? `Name: ${name}` : null,
            senderEmail ? `Reply to: ${senderEmail}` : null,
        ].filter((line) => line !== null);

        window.location.href = `mailto:${email}?subject=${subject}&body=${encodeURIComponent(bodyLines.join('\n'))}`;
    });
};

document.addEventListener('DOMContentLoaded', () => {
    initThemeToggle();
    initMobileNav();
    initRevealObserver();
    initActiveNav();
    initFilterGroup('skills', 'data-skill-filter', 'data-skill-category');
    initFilterGroup('projects', 'data-project-filter', 'data-project-tags');
    initExperienceExpanders();
    initProjectModals();
    initCopyButtons();
    initContactForm();
});
