<script setup>
import { computed, defineComponent, h, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';

const AppIcon = defineComponent({
    name: 'AppIcon',
    props: {
        name: { type: String, required: true },
        class: { type: String, default: '' },
    },
    setup(props) {
        const icons = {
            user: [
                h('path', { d: 'M20 21a8 8 0 1 0-16 0', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
                h('circle', { cx: '12', cy: '7', r: '4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
            ],
            briefcase: [
                h('rect', { x: '3', y: '7', width: '18', height: '12', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
                h('path', { d: 'M3 12h18', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
            ],
            school: [
                h('path', { d: 'M3 9l9-5 9 5-9 5-9-5Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
                h('path', { d: 'M7 11v4c0 1.7 2.2 3 5 3s5-1.3 5-3v-4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
            ],
            puzzle: [
                h('path', { d: 'M10 4h2a2 2 0 1 1 4 0h2v4a2 2 0 1 1 0 4v4h-4a2 2 0 1 1-4 0H6v-4a2 2 0 1 1 0-4V4h4Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
            ],
            mail: [
                h('rect', { x: '3', y: '5', width: '18', height: '14', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'm4 7 8 6 8-6', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            phone: [
                h('path', { d: 'M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3 19.4 19.4 0 0 1-6-6 19.8 19.8 0 0 1-3-8.7A2 2 0 0 1 4.2 2h3a2 2 0 0 1 2 1.7l.5 3a2 2 0 0 1-.6 1.8L7.8 9.8a16 16 0 0 0 6.4 6.4l1.3-1.3a2 2 0 0 1 1.8-.6l3 .5A2 2 0 0 1 22 16.9Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            pin: [
                h('path', { d: 'M12 21s-6-5.4-6-11a6 6 0 0 1 12 0c0 5.6-6 11-6 11Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
                h('circle', { cx: '12', cy: '10', r: '2.5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
            ],
            globe: [
                h('circle', { cx: '12', cy: '12', r: '9', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'M3 12h18M12 3a15 15 0 0 1 0 18M12 3a15 15 0 0 0 0 18', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.4', 'stroke-linecap': 'round' }),
            ],
            github: [
                h('path', { d: 'M9 19c-5 1.5-5-2.5-7-3m14 6v-3.9a3.4 3.4 0 0 0-.9-2.6c3-.3 6.1-1.5 6.1-6.7A5.2 5.2 0 0 0 20 5.2 4.8 4.8 0 0 0 19.9 2S18.7 1.7 16 3.5a13.4 13.4 0 0 0-7 0C6.3 1.7 5.1 2 5.1 2A4.8 4.8 0 0 0 5 5.2a5.2 5.2 0 0 0-1.3 3.6c0 5.2 3.1 6.4 6.1 6.7a3.4 3.4 0 0 0-.9 2.6V22', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            linkedin: [
                h('path', { d: 'M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-4 0v7h-4v-7a6 6 0 0 1 6-6ZM2 9h4v12H2ZM4 5a2 2 0 1 1 0-4 2 2 0 0 1 0 4Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            instagram: [
                h('rect', { x: '3', y: '3', width: '18', height: '18', rx: '5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7' }),
                h('circle', { cx: '12', cy: '12', r: '4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7' }),
                h('circle', { cx: '17.5', cy: '6.5', r: '1', fill: 'currentColor' }),
            ],
            discord: [
                h('path', { d: 'M8 8c3-2 5-2 8 0m-9 8c2 1 7 1 10 0l1-8c-2-1.5-4-2.3-6-2.5L11 7l-1-1.5C8 5.7 6 6.5 4 8l1 8c1 .4 2 .7 3 .8Zm1-5h.01M15 11h.01', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.7', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            code: [
                h('path', { d: 'm9 18-6-6 6-6M15 6l6 6-6 6M14 4l-4 16', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            app: [
                h('rect', { x: '7', y: '3', width: '10', height: '18', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'M11 6h2M10 17h4', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
            ],
            palette: [
                h('path', { d: 'M12 3a9 9 0 1 0 0 18h1a2 2 0 0 0 0-4h-1a2 2 0 1 1 0-4h1a4 4 0 0 0 0-8h-1Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
                h('circle', { cx: '7.5', cy: '10', r: '1', fill: 'currentColor' }),
                h('circle', { cx: '9.5', cy: '7', r: '1', fill: 'currentColor' }),
                h('circle', { cx: '13.5', cy: '7', r: '1', fill: 'currentColor' }),
            ],
            rocket: [
                h('path', { d: 'M5 19c2-1 3.5-2.5 4.5-4.5M15 9l-6 6M14 4c3.5 0 6 2.5 6 6-2 1-4.2 1.3-6 1l-1 1c.3 1.8 0 4-1 6-3.5 0-6-2.5-6-6 2-1 4.2-1.3 6-1l1-1c-.3-1.8 0-4 1-6Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
            ],
            calendar: [
                h('rect', { x: '3', y: '5', width: '18', height: '16', rx: '2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'M8 3v4M16 3v4M3 10h18', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
            ],
            folder: [
                h('path', { d: 'M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linejoin': 'round' }),
            ],
            users: [
                h('path', { d: 'M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
                h('circle', { cx: '10', cy: '7', r: '3', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8' }),
                h('path', { d: 'M20 21v-2a4 4 0 0 0-3-3.87M16 4.13a3 3 0 0 1 0 5.74', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
            ],
            download: [
                h('path', { d: 'M12 3v12', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
                h('path', { d: 'm7 10 5 5 5-5', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }),
                h('path', { d: 'M5 21h14', fill: 'none', stroke: 'currentColor', 'stroke-width': '1.8', 'stroke-linecap': 'round' }),
            ],
        };

        return () =>
            h(
                'svg',
                {
                    viewBox: '0 0 24 24',
                    fill: 'none',
                    xmlns: 'http://www.w3.org/2000/svg',
                    class: props.class,
                    'aria-hidden': 'true',
                },
                icons[props.name] ?? icons.user,
            );
    },
});

const navItems = [
    { label: 'About', href: '#about', icon: 'user', active: true },
    { label: 'Experience', href: '#experience', icon: 'briefcase' },
    { label: 'Education', href: '#education', icon: 'school' },
    { label: 'Projects', href: '#projects', icon: 'folder' },
    { label: 'Contact', href: '#contact', icon: 'mail' },
];

const contacts = [
    { icon: 'mail', value: 'rukhumuddin.md@gmail.com' },
    { icon: 'phone', value: '+91 9989 686 498' },
    { icon: 'pin', value: 'Hyderabad, Telangana, India' },
];

const socials = [
    { icon: 'github', href: '#' },
    { icon: 'linkedin', href: '#' },
    { icon: 'instagram', href: '#' },
];

const skills = [
    { label: 'Laravel', level: 92 },
    { label: 'JavaScript', level: 90 },
    { label: 'React.js', level: 85 },
    { label: 'Node.js', level: 80 },
    { label: 'TypeScript', level: 85 },
    { label: 'Tailwind CSS', level: 90 },
];

const languages = [
    { label: 'English', level: 90 },
    { label: 'Hindi', level: 100 },
];

const whatIDo = [
    {
        title: 'Web Development',
        text: 'Building responsive and scalable web applications with modern technologies.',
        icon: 'code',
        tone: 'text-violet-500 bg-violet-100',
    },
    {
        title: 'App Development',
        text: 'Creating cross-platform mobile applications for iOS and Android.',
        icon: 'app',
        tone: 'text-blue-500 bg-blue-100',
    },
    {
        title: 'UI/UX Design',
        text: 'Designing clean and intuitive interfaces that deliver great experiences.',
        icon: 'palette',
        tone: 'text-green-500 bg-green-100',
    },
    {
        title: 'Performance',
        text: 'Optimizing applications for maximum speed and better performance.',
        icon: 'rocket',
        tone: 'text-purple-500 bg-purple-100',
    },
];

const stats = [
    { value: '10+', label: 'Years Experience', icon: 'calendar' },
    { value: '60+', label: 'Projects Completed', icon: 'folder' },
    { value: '50+', label: 'Happy Clients', icon: 'users' },
];

const projects = [
    {
        title: 'Analytics Dashboard',
        description: 'Dashboard for visualizing business analytics and KPIs in real-time.',
        tags: ['React', 'Node.js', 'MongoDB'],
    },
    {
        title: 'Real Estate Website',
        description: 'Modern real estate platform with property listings and search.',
        tags: ['Next.js', 'Tailwind CSS', 'TypeScript'],
    },
    {
        title: 'E-Commerce Platform',
        description: 'Full-featured e-commerce platform with cart, payments and admin.',
        tags: ['React', 'Stripe', 'Node.js'],
    },
];

const experiences = [
    {
        title: 'Full Stack Developer',
        company: 'XYZ Solutions Pvt. Ltd.',
        period: '2022 – Present',
        text: 'Developing and maintaining scalable web applications using React, Node.js, MongoDB and modern technologies.',
    },
    {
        title: 'Frontend Developer',
        company: 'ABC Tech Solutions',
        period: '2021 – 2022',
        text: 'Built responsive interfaces and integrated REST APIs using JavaScript, React and Tailwind CSS.',
    },
    {
        title: 'Web Developer Intern',
        company: 'Tech Innovations',
        period: '2020 – 2021',
        text: 'Worked on real-world projects and improved application performance and user experience.',
    },
];

const tools = [
    'React',
    'Next.js',
    'TypeScript',
    'Node.js',
    'MongoDB',
    'Tailwind CSS',
    'Git',
    'Docker',
    'Figma',
    'VS Code',
];

const signatureUrl = '/assests/images/my-signature.webp';
const activeTab = ref('About');

const carouselViewport = ref(null);
const currentSlide = ref(whatIDo.length * 2);
const isHovered = ref(false);
const isDragging = ref(false);
const isInstantReset = ref(false);
const dragStartX = ref(0);
const dragOffset = ref(0);
const slideWidth = ref(0);
const slideGap = 16;
const autoSlideMs = 2600;
let autoSlideTimer = null;
let resizeObserver = null;

const duplicatedWhatIDo = computed(() => [...whatIDo, ...whatIDo, ...whatIDo, ...whatIDo, ...whatIDo]);

const trackTransform = computed(() => {
    const offset = currentSlide.value * (slideWidth.value + slideGap) - dragOffset.value;
    return `translateX(-${offset}px)`;
});

const updateSlideWidth = () => {
    if (!carouselViewport.value) {
        return;
    }

    const visibleCards = window.innerWidth < 768 ? 1 : 2;
    slideWidth.value = (carouselViewport.value.clientWidth - slideGap * (visibleCards - 1)) / visibleCards;
};

const stopAutoSlide = () => {
    if (autoSlideTimer) {
        clearInterval(autoSlideTimer);
        autoSlideTimer = null;
    }
};

const startAutoSlide = () => {
    stopAutoSlide();

    autoSlideTimer = setInterval(() => {
        if (!isHovered.value && !isDragging.value) {
            currentSlide.value += 1;
        }
    }, autoSlideMs);
};

const onPointerDown = (event) => {
    isDragging.value = true;
    dragStartX.value = event.clientX;
    dragOffset.value = 0;
};

const onPointerMove = (event) => {
    if (!isDragging.value) {
        return;
    }

    dragOffset.value = event.clientX - dragStartX.value;
};

const onPointerUp = () => {
    if (!isDragging.value) {
        return;
    }

    const threshold = slideWidth.value * 0.18;

    if (dragOffset.value <= -threshold) {
        currentSlide.value += 1;
    } else if (dragOffset.value >= threshold) {
        currentSlide.value -= 1;
    }

    isDragging.value = false;
    dragOffset.value = 0;
};

const handleTrackTransitionEnd = async () => {
    const len = whatIDo.length;

    if (currentSlide.value >= len * 3) {
        isInstantReset.value = true;
        currentSlide.value -= len;
        await nextTick();
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                isInstantReset.value = false;
            });
        });
    } else if (currentSlide.value < len * 2) {
        isInstantReset.value = true;
        currentSlide.value += len;
        await nextTick();
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                isInstantReset.value = false;
            });
        });
    }
};

onMounted(() => {
    updateSlideWidth();
    startAutoSlide();

    resizeObserver = new ResizeObserver(() => {
        updateSlideWidth();
    });

    if (carouselViewport.value) {
        resizeObserver.observe(carouselViewport.value);
    }

    window.addEventListener('pointerup', onPointerUp);
});

const setActiveTab = (label) => {
    activeTab.value = label;
};

onBeforeUnmount(() => {
    stopAutoSlide();

    if (resizeObserver && carouselViewport.value) {
        resizeObserver.unobserve(carouselViewport.value);
    }

    window.removeEventListener('pointerup', onPointerUp);
});
</script>

<template>
    <div class="min-h-screen bg-[#f3f5fb] p-1 text-[#1f2a44] md:p-4">
        <div class="mx-auto grid max-w-[1540px] gap-4 xl:grid-cols-[346px_minmax(0,1fr)]">
            <aside class="rounded-[22px] bg-[linear-gradient(180deg,#10192a_0%,#111a2d_100%)] px-7 py-8 text-white shadow-[0_14px_45px_rgba(15,23,42,0.18)]">
                <div class="flex flex-col items-center">
                    <div class="flex h-[148px] w-[148px] items-center justify-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)]">
                        <div class="flex h-[126px] w-[126px] items-center justify-center rounded-full bg-[#1b2340] text-[60px] font-semibold text-white">
                            R
                        </div>
                    </div>

                    <h1 class="mt-7 text-center text-[38px] font-semibold uppercase leading-none tracking-[-0.03em]">
                        <span class="text-white">MD</span> <span class="text-[#6d72ff]">RUKHUMUDDIN</span>
                    </h1>
                    <p class="mt-3 text-[18px] text-white/88">Full Stack Developer</p>
                    <div class="mt-6 h-[3px] w-[48px] rounded-full bg-[#6a6cff]"></div>
                </div>

                <section class="mt-10">
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/90">Contact</h2>
                    <div class="mt-5 space-y-5">
                        <div v-for="item in contacts" :key="item.value" class="flex items-center gap-4 text-[15px] text-white/90">
                            <AppIcon :name="item.icon" class="h-5 w-5 text-white/90" />
                            <span>{{ item.value }}</span>
                        </div>
                    </div>

                    <div class="mt-7 flex items-center gap-4 text-white/90">
                        <a
                            v-for="item in socials"
                            :key="item.icon"
                            :href="item.href"
                            class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 transition hover:border-[#6d72ff] hover:text-[#8e92ff]"
                        >
                            <AppIcon :name="item.icon" class="h-5 w-5" />
                        </a>
                    </div>
                </section>

                <section class="mt-10">
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/90">Skills Overview</h2>
                    <div class="mt-6 space-y-4">
                        <div v-for="item in skills" :key="item.label">
                            <div class="mb-2 flex items-center justify-between text-[15px]">
                                <span class="text-white/92">{{ item.label }}</span>
                                <span class="text-white/88">{{ item.level }}%</span>
                            </div>
                            <div class="h-[5px] rounded-full bg-white/10">
                                <div class="h-[5px] rounded-full bg-[#6c63ff]" :style="{ width: `${item.level}%` }"></div>
                            </div>
                        </div>
                    </div>
                </section>

                <section class="mt-10">
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/90">Languages</h2>
                    <div class="mt-6 space-y-5">
                        <div v-for="item in languages" :key="item.label">
                            <div class="mb-2 flex items-center justify-between text-[15px]">
                                <span class="text-white/92">{{ item.label }}</span>
                                <span class="text-white/88">{{ item.level }}%</span>
                            </div>
                            <div class="h-[5px] rounded-full bg-white/10">
                                <div class="h-[5px] rounded-full bg-[#6c63ff]" :style="{ width: `${item.level}%` }"></div>
                            </div>
                        </div>
                    </div>
                </section>
            </aside>

            <main class="overflow-hidden rounded-[22px] border border-[#e8eaf3] bg-white shadow-[0_12px_40px_rgba(34,49,91,0.07)]">
                <header class="border-b border-[#eceef5] px-8 py-5">
                    <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
                        <nav class="flex flex-wrap items-center gap-10 text-[15px]">
                            <button
                                v-for="item in navItems"
                                :key="item.label"
                                type="button"
                                @click="setActiveTab(item.label)"
                                :class="[
                                    'relative flex items-center gap-3 pb-3 text-[#4b587c]',
                                    activeTab === item.label ? 'font-medium text-[#5964ff]' : 'font-normal',
                                ]"
                            >
                                <AppIcon :name="item.icon" class="h-4.5 w-4.5" />
                                <span>{{ item.label }}</span>
                                <span
                                    v-if="activeTab === item.label"
                                    class="absolute bottom-[-19px] left-0 h-[3px] w-[102px] rounded-full bg-[#5b63ff]"
                                ></span>
                            </button>
                        </nav>

                        <button class="inline-flex h-[46px] items-center justify-center gap-2 rounded-[10px] border border-[#d9deee] px-6 text-[15px] font-medium text-[#42506f]">
                            <AppIcon name="download" class="h-4.5 w-4.5" />
                            <span>Download CV</span>
                        </button>
                    </div>
                </header>

                <div v-if="activeTab === 'About'" class="grid xl:grid-cols-[1.05fr_0.95fr]">
                    <section class="min-w-0 border-r border-[#eceef5] px-7 py-7" id="about">
                        <div class="flex items-center gap-4">
                            <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                <AppIcon name="user" class="h-4.5 w-4.5" />
                            </div>
                            <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">About Me</h2>
                        </div>

                        <div class="mt-8 grid gap-7 md:grid-cols-[1fr_220px]">
                            <div class="min-w-0">
                                <p class="max-w-[420px] text-[18px] leading-[2] text-[#495778]">
                                    I'm a passionate Full Stack Developer with a strong focus on building user-friendly web applications. I love turning ideas into real products that make a difference.
                                </p>

                                <img :src="signatureUrl" alt="Rukhumuddin signature" class="mt-10 h-auto w-[250px] object-contain">
                            </div>

                            <div class="min-w-0 space-y-5">
                                <article
                                    v-for="item in stats"
                                    :key="item.label"
                                    class="rounded-[18px] border border-[#eff1f7] bg-white px-5 py-5 shadow-[0_6px_22px_rgba(36,48,86,0.05)]"
                                >
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-11 w-11 items-center justify-center rounded-[12px] bg-[#f6f7fb] text-[#6f7592]">
                                            <AppIcon :name="item.icon" class="h-5 w-5" />
                                        </div>
                                        <div class="text-[20px] font-semibold leading-none text-[#222c47]">{{ item.value }}</div>
                                    </div>
                                    <div class="mt-4 text-[14px] text-[#66728e]">{{ item.label }}</div>
                                </article>
                            </div>
                        </div>

                        <div class="mt-8 border-t border-[#eef1f6] pt-8">
                            <div class="flex items-center gap-4">
                                <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="briefcase" class="h-4.5 w-4.5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">What I Do</h2>
                            </div>

                            <div
                                ref="carouselViewport"
                                class="mt-6 w-full overflow-hidden"
                                @mouseenter="isHovered = true"
                                @mouseleave="isHovered = false"
                                @pointermove="onPointerMove"
                                @pointerup="onPointerUp"
                            >
                                <div
                                    class="flex gap-4 ease-out"
                                    :class="[
                                        isDragging ? 'cursor-grabbing select-none transition-none' : 'cursor-pointer',
                                        isInstantReset ? 'transition-none' : 'transition-transform duration-500',
                                    ]"
                                    :style="{ transform: trackTransform }"
                                    @pointerdown="onPointerDown"
                                    @transitionend="handleTrackTransitionEnd"
                                >
                                    <article
                                        v-for="(item, index) in duplicatedWhatIDo"
                                        :key="`${item.title}-${index}`"
                                        class="flex-none rounded-[18px] border border-[#ebeef5] bg-white px-4 py-5 shadow-[0_4px_18px_rgba(41,54,97,0.04)]"
                                        :style="{ width: `${slideWidth}px` }"
                                    >
                                        <div :class="['flex h-[66px] w-[66px] items-center justify-center rounded-full', item.tone]">
                                            <AppIcon :name="item.icon" class="h-7 w-7" />
                                        </div>
                                        <h3 class="mt-5 text-[22px] font-semibold leading-tight text-[#222b45]">{{ item.title }}</h3>
                                        <p class="mt-4 text-[14px] leading-7 text-[#697590]">{{ item.text }}</p>
                                    </article>
                                </div>
                            </div>
                        </div>

                        <div class="mt-8 border-t border-[#eef1f6] pt-8" id="experience">
                            <div class="flex items-center gap-4">
                                <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="briefcase" class="h-4.5 w-4.5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Experience</h2>
                            </div>

                            <div class="relative mt-8 space-y-8 pl-8 before:absolute before:left-[9px] before:top-1 before:h-[calc(100%-22px)] before:w-px before:bg-[#dfe4f0]">
                                <article v-for="item in experiences" :key="item.title" class="relative">
                                    <span class="absolute -left-[31px] top-2 h-[18px] w-[18px] rounded-full border-[3px] border-[#cdd3ff] bg-[#5f67ff]"></span>
                                    <div class="flex flex-col gap-3 md:flex-row md:items-start md:justify-between">
                                        <div>
                                            <h3 class="text-[18px] font-semibold text-[#202b46]">{{ item.title }}</h3>
                                            <p class="mt-1 text-[15px] text-[#5963ff]">{{ item.company }}</p>
                                        </div>
                                        <span class="rounded-[10px] bg-[#f5f6fa] px-4 py-2 text-[14px] text-[#6b7285]">{{ item.period }}</span>
                                    </div>
                                    <p class="mt-4 max-w-[520px] text-[15px] leading-7 text-[#66738f]">{{ item.text }}</p>
                                </article>
                            </div>
                        </div>
                    </section>

                    <section class="min-w-0 px-7 py-7">
                        <div class="flex items-center justify-between gap-4" id="projects">
                            <div class="flex items-center gap-4">
                                <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="folder" class="h-4.5 w-4.5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Featured Projects</h2>
                            </div>
                            <a href="#contact" class="text-[15px] font-medium text-[#5d64ff]">View All →</a>
                        </div>

                        <div class="mt-7 space-y-7">
                            <article v-for="project in projects" :key="project.title" class="grid gap-5 md:grid-cols-[202px_1fr]">
                                <div class="rounded-[16px] border border-[#e9edf7] bg-white p-3 shadow-[0_4px_18px_rgba(39,52,93,0.04)]">
                                    <div class="h-[118px] rounded-[12px] bg-[linear-gradient(135deg,#0d1930,#24365f_52%,#1d2e57)] p-3">
                                        <div class="flex h-full items-center justify-center rounded-[10px] border border-white/8 bg-white/4">
                                            <div class="grid w-full grid-cols-4 gap-2 px-4">
                                                <span v-for="i in 12" :key="i" class="h-5 rounded-[6px] bg-white/10"></span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="pt-1">
                                    <h3 class="text-[22px] font-semibold text-[#202b46]">{{ project.title }}</h3>
                                    <p class="mt-3 max-w-[420px] text-[15px] leading-8 text-[#66738f]">{{ project.description }}</p>
                                    <div class="mt-4 flex flex-wrap gap-3">
                                        <span
                                            v-for="tag in project.tags"
                                            :key="tag"
                                            class="rounded-[8px] bg-[#f4f1ff] px-3 py-1.5 text-[13px] text-[#7364ff]"
                                        >
                                            {{ tag }}
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>

                        <div class="mt-10 border-t border-[#eef1f6] pt-8">
                            <div class="flex items-center gap-4">
                                <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="code" class="h-4.5 w-4.5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Tools & Technologies</h2>
                            </div>

                            <div class="mt-6 grid grid-cols-2 gap-4 md:grid-cols-5">
                                <div
                                    v-for="tool in tools"
                                    :key="tool"
                                    class="flex min-h-[92px] flex-col items-center justify-center rounded-[16px] border border-[#eaedf6] bg-white text-center shadow-[0_4px_18px_rgba(39,52,93,0.04)]"
                                >
                                    <div class="mb-2 text-[#5b64ff]">
                                        <AppIcon name="code" class="h-6 w-6" />
                                    </div>
                                    <span class="text-[14px] text-[#2c3550]">{{ tool }}</span>
                                </div>
                            </div>
                        </div>

                        <section
                            id="education"
                            class="mt-9 rounded-[18px] bg-[linear-gradient(90deg,#6967ff_0%,#6274ff_40%,#4a7cff_100%)] px-7 py-8 text-white shadow-[0_18px_40px_rgba(92,100,255,0.25)]"
                        >
                            <div class="flex flex-col gap-6 md:flex-row md:items-center md:justify-between">
                                <div class="flex items-center gap-5">
                                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#6468ff]">
                                        <AppIcon name="mail" class="h-7 w-7" />
                                    </div>
                                    <div>
                                        <h3 class="text-[30px] font-semibold">Let's Work Together!</h3>
                                        <p class="mt-2 max-w-[440px] text-[15px] text-white/85">
                                            I'm always open to discussing new opportunities and exciting projects.
                                        </p>
                                    </div>
                                </div>

                                <a
                                    href="mailto:admin@rukhumuddin.in"
                                    class="inline-flex h-[54px] items-center justify-center rounded-[10px] bg-white px-7 text-[15px] font-semibold text-[#4f5cff]"
                                >
                                    Contact Me →
                                </a>
                            </div>
                        </section>
                    </section>
                </div>

                <div v-else class="px-8 py-10">
                    <div class="rounded-[18px] border border-[#eceef5] bg-[#fbfcff] px-8 py-16 text-center text-[#66738f]">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-[#f1efff] text-[#6a63ff]">
                            <AppIcon
                                :name="navItems.find((item) => item.label === activeTab)?.icon ?? 'user'"
                                class="h-6 w-6"
                            />
                        </div>
                        <h2 class="mt-6 text-[28px] font-semibold text-[#1f2a44]">{{ activeTab }}</h2>
                        <p class="mt-3 text-[15px]">Content for this tab will be added next.</p>
                    </div>
                </div>
            </main>
        </div>
    </div>
</template>
