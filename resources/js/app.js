import { createApp } from 'vue';
import Chart from 'chart.js/auto';
import '../css/app.css';
import App from './App.vue';
import RichTextEditor from './components/RichTextEditor.vue';

const appRoot = document.getElementById('app');

if (appRoot) {
    let portfolioPayload = {};

    try {
        portfolioPayload = JSON.parse(appRoot.dataset.portfolio || '{}');
    } catch {
        portfolioPayload = {};
    }

    createApp(App, {
        currentPage: portfolioPayload.currentPage || 'about',
        profile: portfolioPayload.profile || {},
        featuredSkills: Array.isArray(portfolioPayload.featuredSkills) ? portfolioPayload.featuredSkills : [],
        skillGroups: Array.isArray(portfolioPayload.skillGroups) ? portfolioPayload.skillGroups : [],
        featuredProjects: Array.isArray(portfolioPayload.featuredProjects) ? portfolioPayload.featuredProjects : [],
        recentPosts: Array.isArray(portfolioPayload.recentPosts) ? portfolioPayload.recentPosts : [],
        projects: Array.isArray(portfolioPayload.projects) ? portfolioPayload.projects : [],
        projectCategories: Array.isArray(portfolioPayload.projectCategories) ? portfolioPayload.projectCategories : [],
        experiences: Array.isArray(portfolioPayload.experiences) ? portfolioPayload.experiences : [],
        education: Array.isArray(portfolioPayload.education) ? portfolioPayload.education : [],
        blogData: portfolioPayload.blogData || null,
        blogPostData: portfolioPayload.blogPostData || null,
        aiStudioData: portfolioPayload.aiStudioData || null,
        analyticsViewToken: portfolioPayload.analyticsViewToken || null,
    }).mount('#app');
}

document.querySelectorAll('input[data-switch-toggle]').forEach((toggle) => {
    const container = toggle.closest('label');
    const track = container?.querySelector('[data-switch-track]');
    const knob = container?.querySelector('[data-switch-knob]');
    const label = container?.querySelector('[data-switch-label]');

    const syncSwitch = () => {
        if (!track || !knob || !label) {
            return;
        }

        label.textContent = toggle.checked ? 'ON' : 'OFF';
        track.classList.toggle('bg-[#5b4ef8]', toggle.checked);
        track.classList.toggle('bg-[#3a4053]', !toggle.checked);
        knob.classList.toggle('left-[42px]', toggle.checked);
        knob.classList.toggle('left-[4px]', !toggle.checked);
    };

    toggle.addEventListener('change', syncSwitch);
    syncSwitch();
});

document.querySelectorAll('[data-rich-text-root]').forEach((element) => {
    createApp(RichTextEditor, {
        inputName: element.dataset.inputName,
        initialContent: element.dataset.initialContent ?? '',
        placeholder: element.dataset.placeholder ?? 'Start writing...',
    }).mount(element);
});

const closeCustomSelects = (exceptId = null) => {
    document.querySelectorAll('[data-custom-select-panel]').forEach((panel) => {
        const root = panel.closest('[data-custom-select-root]');

        if (!root || root.dataset.customSelectId === exceptId) {
            return;
        }

        panel.classList.add('hidden');
        root.querySelector('[data-custom-select-button]')?.setAttribute('aria-expanded', 'false');
        root.querySelector('svg')?.classList.remove('rotate-180');
    });
};

document.querySelectorAll('select[data-custom-select]').forEach((select, index) => {
    const root = document.createElement('div');
    const selectId = `custom-select-${index}`;
    root.dataset.customSelectRoot = 'true';
    root.dataset.customSelectId = selectId;
    root.className = 'relative';

    select.parentNode.insertBefore(root, select);
    root.appendChild(select);

    select.classList.add('sr-only');
    select.tabIndex = -1;

    const button = document.createElement('button');
    button.type = 'button';
    button.dataset.customSelectButton = 'true';
    button.setAttribute('aria-expanded', 'false');
    button.className = 'flex h-[58px] w-full items-center justify-between rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-left text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition hover:border-white/14 focus:border-[#5d66ff]';

    const label = document.createElement('span');
    label.className = 'truncate';

    const icon = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
    icon.setAttribute('viewBox', '0 0 20 20');
    icon.setAttribute('fill', 'none');
    icon.setAttribute('aria-hidden', 'true');
    icon.setAttribute('class', 'h-4 w-4 shrink-0 text-white/82 transition duration-200');

    const iconPath = document.createElementNS('http://www.w3.org/2000/svg', 'path');
    iconPath.setAttribute('d', 'm5 7.5 5 5 5-5');
    iconPath.setAttribute('stroke', 'currentColor');
    iconPath.setAttribute('stroke-width', '1.8');
    iconPath.setAttribute('stroke-linecap', 'round');
    iconPath.setAttribute('stroke-linejoin', 'round');
    icon.appendChild(iconPath);

    button.appendChild(label);
    button.appendChild(icon);

    const panel = document.createElement('div');
    panel.dataset.customSelectPanel = 'true';
    panel.className = 'absolute left-0 right-0 top-[calc(100%+10px)] z-30 hidden overflow-hidden rounded-[20px] border border-white/10 bg-[#161d31] shadow-[0_22px_48px_rgba(4,10,24,0.44)]';

    const list = document.createElement('div');
    list.className = 'max-h-[260px] overflow-y-auto p-2';
    panel.appendChild(list);

    root.appendChild(button);
    root.appendChild(panel);

    const syncButtonText = () => {
        const option = select.options[select.selectedIndex];
        label.textContent = option ? option.textContent : 'Select option';
        button.classList.toggle('opacity-45', select.disabled);
        button.disabled = select.disabled;
    };

    const buildOptions = () => {
        list.innerHTML = '';

        [...select.options].forEach((option, optionIndex) => {
            const optionButton = document.createElement('button');
            optionButton.type = 'button';
            optionButton.className = 'flex w-full items-center justify-between rounded-[14px] px-4 py-3 text-left text-[15px] text-white/78 transition hover:bg-white/[0.06] hover:text-white';

            if (option.disabled) {
                optionButton.disabled = true;
                optionButton.classList.add('cursor-not-allowed', 'opacity-35');
            }

            if (optionIndex === select.selectedIndex) {
                optionButton.classList.add('bg-[#5d66ff]/18', 'text-white');
            }

            const optionText = document.createElement('span');
            optionText.className = 'truncate';
            optionText.textContent = option.textContent;

            optionButton.appendChild(optionText);

            if (optionIndex === select.selectedIndex) {
                const check = document.createElement('span');
                check.className = 'ml-3 inline-flex h-2.5 w-2.5 rounded-full bg-[#6a6eff] shadow-[0_0_0_4px_rgba(106,110,255,0.18)]';
                optionButton.appendChild(check);
            }

            optionButton.addEventListener('click', () => {
                select.selectedIndex = optionIndex;
                select.dispatchEvent(new Event('change', { bubbles: true }));
                closeCustomSelects();
                buildOptions();
                syncButtonText();
            });

            list.appendChild(optionButton);
        });
    };

    button.addEventListener('click', () => {
        if (button.disabled) {
            return;
        }

        const isOpen = !panel.classList.contains('hidden');
        closeCustomSelects(isOpen ? null : selectId);
        panel.classList.toggle('hidden', isOpen);
        button.setAttribute('aria-expanded', String(!isOpen));
        icon.classList.toggle('rotate-180', !isOpen);
    });

    select.addEventListener('change', () => {
        syncButtonText();
        buildOptions();
    });

    syncButtonText();
    buildOptions();
});

document.addEventListener('click', (event) => {
    if (event.target.closest('[data-custom-select-root]')) {
        return;
    }

    closeCustomSelects();
});

const profileViewsCanvas = document.getElementById('profile-views-chart');

if (profileViewsCanvas) {
    const context = profileViewsCanvas.getContext('2d');

    let labels = [];
    let values = [];

    try {
        labels = JSON.parse(profileViewsCanvas.dataset.labels || '[]');
        values = JSON.parse(profileViewsCanvas.dataset.values || '[]');
    } catch {
        labels = [];
        values = [];
    }

    const numericValues = Array.isArray(values) ? values.map((v) => Number(v) || 0) : [];
    const maxVal = numericValues.length > 0 ? Math.max(...numericValues) : 0;
    const suggestedMax = maxVal <= 5 ? 5 : Math.ceil(maxVal * 1.25);

    const gradient = context.createLinearGradient(0, 0, 0, profileViewsCanvas.height || 320);
    gradient.addColorStop(0, 'rgba(106, 99, 255, 0.38)');
    gradient.addColorStop(1, 'rgba(106, 99, 255, 0)');

    new Chart(context, {
        type: 'line',
        data: {
            labels: Array.isArray(labels) ? labels : [],
            datasets: [
                {
                    label: 'Views',
                    data: numericValues,
                    borderColor: '#7a67ff',
                    backgroundColor: gradient,
                    fill: true,
                    cubicInterpolationMode: 'monotone',
                    tension: 0.42,
                    pointRadius: numericValues.length > 15 ? 3 : 6,
                    pointHoverRadius: 7,
                    pointBackgroundColor: '#7a67ff',
                    pointBorderColor: '#d9d4ff',
                    pointBorderWidth: 2,
                },
            ],
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false,
                },
                tooltip: {
                    displayColors: true,
                    backgroundColor: '#12192d',
                    borderColor: 'rgba(255,255,255,0.06)',
                    borderWidth: 1,
                    titleColor: '#ffffff',
                    bodyColor: '#cfd4e6',
                    padding: 14,
                    cornerRadius: 14,
                    callbacks: {
                        label(context) {
                            return `Views ${context.parsed.y}`;
                        },
                    },
                },
            },
            interaction: {
                intersect: false,
                mode: 'index',
            },
            scales: {
                x: {
                    grid: {
                        display: false,
                        drawBorder: false,
                    },
                    border: {
                        display: false,
                    },
                    ticks: {
                        autoSkip: true,
                        maxTicksLimit: 8,
                        color: '#9aa0b4',
                        font: {
                            family: 'Poppins, sans-serif',
                            size: 12,
                        },
                    },
                },
                y: {
                    min: 0,
                    suggestedMax,
                    ticks: {
                        precision: 0,
                        color: '#9aa0b4',
                        font: {
                            family: 'Poppins, sans-serif',
                            size: 12,
                        },
                    },
                    grid: {
                        color: 'rgba(255,255,255,0.06)',
                        drawBorder: false,
                    },
                    border: {
                        display: false,
                    },
                },
            },
        },
    });
}
