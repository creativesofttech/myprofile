<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue';
import AiStudioSection from './components/AiStudioSection.vue';
import AppIcon from './components/AppIcon.vue';
import BlogIndexSection from './components/BlogIndexSection.vue';
import BlogPostSection from './components/BlogPostSection.vue';
import ContactSection from './components/ContactSection.vue';
import EducationSection from './components/EducationSection.vue';
import ExperienceSection from './components/ExperienceSection.vue';
import FeaturedProjectsList from './components/FeaturedProjectsList.vue';
import ImageLightbox from './components/ImageLightbox.vue';
import ProfileSidebarContent from './components/ProfileSidebarContent.vue';
import RecentBlogPostsList from './components/RecentBlogPostsList.vue';
import SkillsExpertiseSection from './components/SkillsExpertiseSection.vue';

const props = defineProps({
    currentPage: {
        type: String,
        default: 'about',
    },
    profile: {
        type: Object,
        default: () => ({}),
    },
    featuredSkills: {
        type: Array,
        default: () => [],
    },
    skillGroups: {
        type: Array,
        default: () => [],
    },
    featuredProjects: {
        type: Array,
        default: () => [],
    },
    recentPosts: {
        type: Array,
        default: () => [],
    },
    projects: {
        type: Array,
        default: () => [],
    },
    projectCategories: {
        type: Array,
        default: () => [],
    },
    experiences: {
        type: Array,
        default: () => [],
    },
    education: {
        type: Array,
        default: () => [],
    },
    blogData: {
        type: Object,
        default: null,
    },
    blogPostData: {
        type: Object,
        default: null,
    },
    aiStudioData: {
        type: Object,
        default: null,
    },
    analyticsViewToken: {
        type: String,
        default: null,
    },
});

const navItems = [
    { key: 'about', label: 'About', href: '/', icon: 'user' },
    { key: 'experience', label: 'Experience', href: '/experience', icon: 'briefcase' },
    { key: 'education', label: 'Education', href: '/education', icon: 'school' },
    { key: 'projects', label: 'Projects', href: '/projects', icon: 'folder' },
    { key: 'ai-studio', label: 'AI Studio', href: '/ai-studio', icon: 'sparkles' },
    { key: 'blog', label: 'Blog', href: '/blog', icon: 'doc' },
    { key: 'contact', label: 'Contact', href: '/contact', icon: 'mail' },
];

const mobileLeftNavItems = navItems.filter((item) => ['about', 'experience'].includes(item.key));
const mobileRightNavItems = navItems.filter((item) => ['projects', 'blog'].includes(item.key));

const activeNavPage = computed(() => (props.currentPage === 'blog-post' ? 'blog' : props.currentPage));

const selectedProjectCategory = ref('All');
const filteredProjects = computed(() => {
    if (selectedProjectCategory.value === 'All') {
        return props.projects;
    }

    return props.projects.filter((project) => project.category === selectedProjectCategory.value);
});

const contacts = computed(() => [
    { icon: 'mail', value: props.profile.personal_email || 'rukhumuddin.md@gmail.com' },
    { icon: 'phone', value: props.profile.phone_number || '+91 9989 686 498' },
    { icon: 'pin', value: props.profile.location || 'Hyderabad, Telangana, India' },
]);

const formatWhatsappUrl = (rawPhone) => {
    let digits = String(rawPhone || '').replace(/\D/g, '');
    if (!digits) {
        return '';
    }

    if (digits.length === 10) {
        digits = `91${digits}`;
    } else if (digits.length === 11 && digits.startsWith('0')) {
        digits = `91${digits.slice(1)}`;
    }

    return `https://wa.me/${digits}`;
};

const socials = computed(() => {
    const whatsappHref = formatWhatsappUrl(props.profile.phone_number || '+91 9989 686 498');
    const configured = [
        { icon: 'github', label: 'GitHub', href: props.profile.github_account },
        { icon: 'linkedin', label: 'LinkedIn', href: props.profile.linkedin_profile },
        { icon: 'whatsapp', label: 'WhatsApp Me', href: whatsappHref },
        { icon: 'instagram', label: 'Instagram', href: props.profile.instagram },
    ].filter((item) => Boolean(item.href));

    return configured.length > 0
        ? configured
        : [
            { icon: 'github', label: 'GitHub', href: '#' },
            { icon: 'linkedin', label: 'LinkedIn', href: '#' },
            { icon: 'whatsapp', label: 'WhatsApp Me', href: whatsappHref || '#' },
            { icon: 'instagram', label: 'Instagram', href: '#' },
        ];
});

const whatIDo = [
    {
        title: 'Full-Stack Web & CRM',
        text: 'Building business-critical web platforms, custom CRMs, and workflow tools with Laravel, PHP, Vue.js, and Nuxt.js.',
        icon: 'code',
        tone: 'text-violet-500 bg-violet-100',
    },
    {
        title: 'Backend & Mobile APIs',
        text: 'Architecting secure REST APIs, listings, and scalable backend services powering web platforms and mobile apps.',
        icon: 'layers',
        tone: 'text-blue-500 bg-blue-100',
    },
    {
        title: 'API & SaaS Integrations',
        text: 'Integrating Plaid banking sync, Firebase, headless WordPress, and subscription billing workflows end-to-end.',
        icon: 'rocket',
        tone: 'text-emerald-600 bg-emerald-100',
    },
    {
        title: 'Database & Performance',
        text: 'Designing maintainable MySQL schemas and tuning backend queries and workflows for speed and reliability.',
        icon: 'database',
        tone: 'text-amber-600 bg-amber-100',
    },
    {
        title: 'Tech Leadership',
        text: 'Guiding engineering teams, mentoring developers, and driving technical delivery across complex products.',
        icon: 'users',
        tone: 'text-indigo-600 bg-indigo-100',
    },
    {
        title: 'AI & Vibe Coding',
        text: 'Shipping AI-accelerated web products using LLM APIs, prompt engineering, and rapid agentic workflows.',
        icon: 'sparkles',
        tone: 'text-purple-500 bg-purple-100',
    },
];

const stats = computed(() => [
    { value: props.profile.experience || '10+', label: 'Years Experience', icon: 'calendar' },
    { value: '60+', label: 'Projects Completed', icon: 'folder' },
    { value: '50+', label: 'Happy Clients', icon: 'users' },
]);

const aboutMeText = computed(
    () =>
        props.profile.about_me ||
        "I'm a passionate Full Stack Developer with a strong focus on building user-friendly web applications. I love turning ideas into real products that make a difference.",
);

const isMobileMenuOpen = ref(false);
const isMobileHeaderVisible = ref(true);
let lastScrollY = 0;

const onWindowScroll = () => {
    if (isMobileMenuOpen.value || lightboxState.value.open) {
        return;
    }

    const currentScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
    if (currentScrollY <= 12) {
        isMobileHeaderVisible.value = true;
        lastScrollY = currentScrollY;
        return;
    }

    const delta = currentScrollY - lastScrollY;
    if (Math.abs(delta) < 6) {
        return;
    }

    isMobileHeaderVisible.value = delta < 0;
    lastScrollY = currentScrollY;
};

const closeMobileMenu = () => {
    isMobileMenuOpen.value = false;
};

const lightboxState = ref({
    open: false,
    variant: 'project',
    src: '',
    alt: '',
    title: '',
    subtitle: '',
    category: '',
    link: '',
    items: [],
    index: -1,
});

const applyProjectToLightbox = (project, items, index) => {
    lightboxState.value = {
        open: true,
        variant: 'project',
        src: project.featured_image_url,
        alt: project.title || 'Project screenshot',
        title: project.title || '',
        subtitle: project.client || '',
        category: project.category || '',
        link: project.url || '',
        items,
        index,
    };
};

const openProjectLightbox = (project, list = []) => {
    if (!project?.featured_image_url) {
        return;
    }

    const previewable = (list || []).filter((item) => Boolean(item?.featured_image_url));
    const idx = previewable.findIndex(
        (item) => (project.id && item.id === project.id) || item.featured_image_url === project.featured_image_url,
    );

    applyProjectToLightbox(project, previewable, idx >= 0 ? idx : 0);
};

const openAiCreativeLightbox = (post, list = []) => {
    const mapPost = (item) => ({
        id: item.id,
        title: item.title,
        client: [item.handle, item.client_name].filter(Boolean).join(' · '),
        category: item.post_type,
        featured_image_url: item.image_url,
        url: item.instagram_url,
    });

    openProjectLightbox(mapPost(post), (list || []).map(mapPost));
};

const openAvatarLightbox = () => {
    if (!props.profile?.avatar_url) {
        return;
    }

    if (isMobileMenuOpen.value) {
        closeMobileMenu();
    }

    lightboxState.value = {
        open: true,
        variant: 'avatar',
        src: props.profile.avatar_url,
        alt: props.profile.full_name || 'Profile avatar',
        title: props.profile.full_name || '',
        subtitle: props.profile.title || props.profile.role || 'Full Stack Developer',
        category: '',
        link: '',
        items: [],
        index: -1,
    };
};

const stepLightbox = (delta) => {
    const items = lightboxState.value.items;
    if (!items || items.length < 2) {
        return;
    }

    const current = lightboxState.value.index >= 0 ? lightboxState.value.index : 0;
    const nextIndex = (current + delta + items.length) % items.length;
    applyProjectToLightbox(items[nextIndex], items, nextIndex);
};

const closeLightbox = () => {
    lightboxState.value.open = false;
};

const onKeyDown = (event) => {
    if (event.key === 'Escape' && !lightboxState.value.open && isMobileMenuOpen.value) {
        closeMobileMenu();
    }
};

const carouselViewport = ref(null);
const currentSlide = ref(whatIDo.length * 2);
const isHovered = ref(false);
const isDragging = ref(false);
const isInstantReset = ref(false);
const dragStartX = ref(0);
const dragOffset = ref(0);
const slideWidth = ref(0);
const slideGap = 16;
let autoSlideTimer = null;
let resizeObserver = null;

const duplicatedWhatIDo = computed(() => [...whatIDo, ...whatIDo, ...whatIDo, ...whatIDo, ...whatIDo]);
const trackTransform = computed(() => `translateX(-${currentSlide.value * (slideWidth.value + slideGap) - dragOffset.value}px)`);

const updateSlideWidth = () => {
    if (!carouselViewport.value) return;
    const visibleCards = window.innerWidth < 768 ? 1 : 2;
    slideWidth.value = (carouselViewport.value.clientWidth - slideGap * (visibleCards - 1)) / visibleCards;
};

const stopAutoSlide = () => {
    if (autoSlideTimer) {
        clearInterval(autoSlideTimer);
        autoSlideTimer = null;
    }
};

const normalizeSlidePosition = async () => {
    const len = whatIDo.length;
    if (currentSlide.value >= len * 3 || currentSlide.value < len * 2) {
        isInstantReset.value = true;
        currentSlide.value = len * 2 + ((((currentSlide.value - len * 2) % len) + len) % len);
        await nextTick();
        requestAnimationFrame(() => requestAnimationFrame(() => {
            isInstantReset.value = false;
        }));
    }
};

const startAutoSlide = () => {
    stopAutoSlide();
    autoSlideTimer = setInterval(async () => {
        if (document.hidden || isHovered.value || isDragging.value) return;
        if (currentSlide.value >= whatIDo.length * 3) {
            await normalizeSlidePosition();
        }
        currentSlide.value += 1;
    }, 2600);
};

const onPointerDown = (event) => {
    isDragging.value = true;
    dragStartX.value = event.clientX;
    dragOffset.value = 0;
};

const onPointerMove = (event) => {
    if (!isDragging.value) return;
    dragOffset.value = event.clientX - dragStartX.value;
};

const onPointerUp = () => {
    if (!isDragging.value) return;
    const threshold = slideWidth.value * 0.18;
    if (dragOffset.value <= -threshold) currentSlide.value += 1;
    else if (dragOffset.value >= threshold) currentSlide.value -= 1;
    isDragging.value = false;
    dragOffset.value = 0;
};

const handleTrackTransitionEnd = async (event) => {
    if (event && (event.target !== event.currentTarget || (event.propertyName && event.propertyName !== 'transform'))) {
        return;
    }

    await normalizeSlidePosition();
};

let activeAccumulatedMs = 0;
let visibleStartedAt = document.visibilityState === 'visible' ? Date.now() : null;
let lastSentDurationSeconds = 0;

const flushAnalyticsDuration = () => {
    if (!props.analyticsViewToken) {
        return;
    }

    const now = Date.now();
    if (visibleStartedAt !== null) {
        activeAccumulatedMs += now - visibleStartedAt;
        visibleStartedAt = document.visibilityState === 'visible' ? now : null;
    }

    const seconds = Math.min(1800, Math.round(activeAccumulatedMs / 1000));
    if (seconds <= 0 || seconds <= lastSentDurationSeconds) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const formData = new FormData();
    formData.append('token', props.analyticsViewToken);
    formData.append('duration', String(seconds));
    if (csrfToken) {
        formData.append('_token', csrfToken);
    }

    lastSentDurationSeconds = seconds;

    if (navigator.sendBeacon) {
        navigator.sendBeacon('/analytics/duration', formData);
    } else {
        fetch('/analytics/duration', { method: 'POST', body: formData, keepalive: true }).catch(() => {});
    }
};

const onVisibilityChange = () => {
    if (document.visibilityState === 'hidden') {
        stopAutoSlide();
        flushAnalyticsDuration();
    } else {
        if (visibleStartedAt === null) {
            visibleStartedAt = Date.now();
        }
        if (carouselViewport.value) {
            updateSlideWidth();
            normalizeSlidePosition();
            startAutoSlide();
        }
    }
};

onMounted(() => {
    if (carouselViewport.value) {
        updateSlideWidth();
        startAutoSlide();
        resizeObserver = new ResizeObserver(() => updateSlideWidth());
        resizeObserver.observe(carouselViewport.value);
    }
    window.addEventListener('pointerup', onPointerUp);
    window.addEventListener('keydown', onKeyDown);
    lastScrollY = Math.max(0, window.scrollY || window.pageYOffset || 0);
    window.addEventListener('scroll', onWindowScroll, { passive: true });
    document.addEventListener('visibilitychange', onVisibilityChange);
    window.addEventListener('pagehide', flushAnalyticsDuration);
});

onBeforeUnmount(() => {
    flushAnalyticsDuration();
    stopAutoSlide();
    if (resizeObserver && carouselViewport.value) resizeObserver.unobserve(carouselViewport.value);
    window.removeEventListener('pointerup', onPointerUp);
    window.removeEventListener('keydown', onKeyDown);
    window.removeEventListener('scroll', onWindowScroll);
    document.removeEventListener('visibilitychange', onVisibilityChange);
    window.removeEventListener('pagehide', flushAnalyticsDuration);
});
</script>

<template>
    <div class="min-h-screen bg-[#f3f5fb] p-1 text-[#1f2a44] md:p-4">
        <div class="mx-auto grid min-h-[calc(100vh-0.5rem)] max-w-[1540px] gap-4 md:min-h-[calc(100vh-2rem)] xl:grid-cols-[346px_minmax(0,1fr)]">
            <aside class="hidden rounded-[22px] bg-[linear-gradient(180deg,#10192a_0%,#111a2d_100%)] px-7 py-8 text-white shadow-[0_14px_45px_rgba(15,23,42,0.18)] xl:block">
                <ProfileSidebarContent
                    :profile="profile"
                    :contacts="contacts"
                    :socials="socials"
                    :nav-items="navItems"
                    :current-page="activeNavPage"
                    @preview-avatar="openAvatarLightbox"
                />
            </aside>

            <main class="overflow-hidden rounded-[22px] border border-[#e8eaf3] bg-white shadow-[0_12px_40px_rgba(34,49,91,0.07)] max-xl:rounded-none max-xl:border-0 max-xl:bg-transparent max-xl:shadow-none max-xl:pt-[65px] md:max-xl:pt-[53px] max-xl:pb-24">
                <header
                    class="fixed inset-x-0 top-0 z-20 flex items-center justify-between border-b border-[#e8eaf3] bg-white/95 px-4 py-3.5 shadow-[0_4px_16px_rgba(34,49,91,0.05)] backdrop-blur transition-transform duration-200 will-change-transform xl:hidden"
                    :class="isMobileHeaderVisible ? 'translate-y-0' : '-translate-y-full'"
                >
                    <a href="/" :aria-label="profile.full_name || 'Home'" class="inline-flex items-center">
                        <img
                            v-if="profile.avatar_url"
                            :src="profile.avatar_url"
                            :alt="profile.full_name || 'Profile avatar'"
                            class="h-9 w-9 shrink-0 rounded-full object-cover"
                        >
                        <span v-else class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#151e34] text-[15px] font-semibold text-white">
                            {{ profile.initial || 'R' }}
                        </span>
                    </a>
                    <button
                        type="button"
                        @click="isMobileMenuOpen = true"
                        aria-label="Open side menu"
                        :aria-expanded="isMobileMenuOpen"
                        class="inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-[12px] text-[#2a3552] transition hover:bg-[#f3f5fb] hover:text-[#5b63ff]"
                    >
                        <AppIcon name="dots" class="h-5 w-5" />
                    </button>
                </header>

                <header class="hidden border-b border-[#eceef5] px-8 py-5 xl:block">
                    <div class="flex items-center justify-between gap-4">
                        <nav class="flex flex-wrap items-center gap-5 2xl:gap-7 text-[14px] 2xl:text-[15px]">
                            <a
                                v-for="item in navItems"
                                :key="item.key"
                                :href="item.href"
                                :class="[
                                    'relative flex items-center gap-2.5 pb-3 transition hover:text-[#5964ff]',
                                    activeNavPage === item.key ? 'font-medium text-[#5964ff]' : 'text-[#4b587c]',
                                ]"
                            >
                                <AppIcon :name="item.icon" class="h-4.5 w-4.5" />
                                <span>{{ item.label }}</span>
                                <span
                                    v-if="activeNavPage === item.key"
                                    class="absolute bottom-[-19px] left-0 right-0 h-[3px] rounded-full bg-[#5b63ff]"
                                ></span>
                            </a>
                        </nav>

                        <a
                            v-if="profile.resume_url"
                            :href="profile.resume_url"
                            target="_blank"
                            rel="noopener noreferrer"
                            download
                            class="inline-flex h-[46px] items-center justify-center gap-2 rounded-[10px] border border-[#d9deee] px-6 text-[15px] font-medium text-[#42506f] transition hover:border-[#5b63ff] hover:text-[#5964ff]"
                        >
                            <AppIcon name="download" class="h-4.5 w-4.5" />
                            <span>Download CV</span>
                        </a>
                        <button
                            v-else
                            type="button"
                            class="inline-flex h-[46px] items-center justify-center gap-2 rounded-[10px] border border-[#d9deee] px-6 text-[15px] font-medium text-[#42506f]"
                        >
                            <AppIcon name="download" class="h-4.5 w-4.5" />
                            <span>Download CV</span>
                        </button>
                    </div>
                </header>

                <template v-if="currentPage === 'about'">
                    <section class="xl:hidden px-4 pb-8 pt-5 sm:px-6 md:px-8">
                        <div class="flex items-center gap-4">
                            <div class="flex h-11 w-11 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                                <AppIcon name="user" class="h-5 w-5" />
                            </div>
                            <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#2a3250]">About Me</h2>
                        </div>

                        <div class="mt-7 grid grid-cols-[minmax(0,1fr)_140px] items-center gap-4 sm:grid-cols-[minmax(0,1fr)_210px] sm:gap-6">
                            <div class="min-w-0">
                                <p class="text-[28px] leading-none text-[#616c85] sm:text-[40px]">Hi, I'm</p>
                                <h1 class="mt-4 text-[30px] font-semibold leading-[0.98] tracking-[-0.05em] text-[#162443] sm:text-[52px] md:text-[58px]">
                                    <span class="text-[#162443]">Mohammed</span> <span class="text-[#5f63ff]">RUKHUMUDDIN</span>
                                </h1>
                                <p class="mt-4 text-[18px] text-[#67738d] sm:text-[28px]">{{ profile.title || 'Full Stack Developer' }}</p>
                            </div>

                            <div class="mx-auto flex h-[140px] w-[140px] items-center justify-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#ecebff_0%,#e7e6ff_60%,#e3e0ff_100%)] sm:h-[210px] sm:w-[210px]">
                                <button
                                    v-if="profile.avatar_url"
                                    type="button"
                                    :aria-label="`Enlarge ${profile.full_name || 'profile'} photo`"
                                    class="group block h-[120px] w-[120px] cursor-zoom-in overflow-hidden rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#5b6be1] sm:h-[180px] sm:w-[180px]"
                                    @click="openAvatarLightbox"
                                >
                                    <img
                                        :src="profile.avatar_url"
                                        :alt="profile.full_name || 'Profile avatar'"
                                        class="h-full w-full rounded-full object-cover transition-transform duration-200 group-hover:scale-105"
                                    >
                                </button>
                                <div v-else class="flex h-[120px] w-[120px] items-center justify-center rounded-full bg-[linear-gradient(180deg,#1d2438_0%,#111827_100%)] text-[56px] font-semibold text-white sm:h-[180px] sm:w-[180px] sm:text-[78px]">
                                    {{ profile.initial || 'R' }}
                                </div>
                            </div>
                        </div>

                        <p class="mt-6 text-[16px] leading-[1.8] text-[#58647f] sm:text-[18px]">
                            {{ aboutMeText }}
                        </p>

                        <div class="mt-6 grid grid-cols-1 gap-3 sm:grid-cols-3 sm:gap-4">
                            <article v-for="item in stats" :key="item.label" class="rounded-[18px] border border-[#eff1f7] bg-white px-3 py-3 shadow-[0_8px_26px_rgba(36,48,86,0.07)] sm:px-5 sm:py-5">
                                <div class="flex items-center gap-2.5 sm:gap-4">
                                    <div class="flex h-8 w-8 flex-none items-center justify-center rounded-full bg-[#f3f2ff] text-[#5f63ff] sm:h-12 sm:w-12">
                                        <AppIcon :name="item.icon" class="h-3.5 w-3.5 sm:h-5 sm:w-5" />
                                    </div>
                                    <div class="text-[18px] font-semibold leading-none text-[#202b46] sm:text-[20px]">{{ item.value }}</div>
                                </div>
                                <div class="mt-3 text-[12px] leading-[1.35] text-[#6b7690] sm:text-[14px]">{{ item.label }}</div>
                            </article>
                        </div>

                        <div class="mt-10 border-t border-[#eef1f6] pt-7">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                                        <AppIcon name="folder" class="h-5 w-5" />
                                    </div>
                                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Featured Projects</h2>
                                </div>
                                <a href="/projects" class="text-[15px] font-medium text-[#5d64ff]">View All →</a>
                            </div>

                            <FeaturedProjectsList
                                :projects="featuredProjects"
                                variant="mobile"
                                @preview="openProjectLightbox($event, featuredProjects)"
                            />
                        </div>

                        <div class="mt-10 border-t border-[#eef1f6] pt-7">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                                        <AppIcon name="doc" class="h-5 w-5" />
                                    </div>
                                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Recent Posts</h2>
                                </div>
                                <a href="/blog" class="text-[15px] font-medium text-[#5d64ff]">View All →</a>
                            </div>

                            <RecentBlogPostsList :posts="recentPosts" variant="mobile" />
                        </div>

                        <div class="mt-10 border-t border-[#eef1f6] pt-7">
                            <div class="flex items-center gap-4">
                                <div class="flex h-11 w-11 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="briefcase" class="h-5 w-5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">What I Do</h2>
                            </div>
                            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                                <article v-for="item in whatIDo" :key="item.title" class="rounded-[22px] border border-[#eceef5] bg-white px-4 pb-4 pt-3 text-center shadow-[0_8px_24px_rgba(39,52,93,0.05)]">
                                    <div :class="['flex h-[44px] w-[44px] items-center justify-center rounded-full', item.tone]">
                                        <AppIcon :name="item.icon" class="h-6 w-6" />
                                    </div>
                                    <h3 class="mt-3 text-[17px] font-semibold leading-tight text-[#222b45]">{{ item.title }}</h3>
                                    <p class="mt-3 text-[14px] leading-[1.8] text-[#697590]">{{ item.text }}</p>
                                </article>
                            </div>
                        </div>

                        <SkillsExpertiseSection :groups="skillGroups" :compact="true" />
                    </section>

                    <div class="hidden xl:grid xl:grid-cols-[1.05fr_0.95fr]">
                        <section class="min-w-0 border-r border-[#eceef5] px-7 py-7">
                            <div class="flex items-center gap-4">
                                <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                    <AppIcon name="user" class="h-4.5 w-4.5" />
                                </div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">About Me</h2>
                            </div>
                            <div class="mt-5">
                                <p class="text-[18px] leading-[1.9] text-[#495778]">{{ aboutMeText }}</p>
                                <div class="mt-6 grid grid-cols-3 gap-4">
                                    <article v-for="item in stats" :key="item.label" class="rounded-[18px] border border-[#eff1f7] bg-white px-4 py-4 shadow-[0_6px_22px_rgba(36,48,86,0.05)]">
                                        <div class="flex items-center gap-3">
                                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#f3f2ff] text-[#5f63ff]">
                                                <AppIcon :name="item.icon" class="h-5 w-5" />
                                            </div>
                                            <div class="text-[20px] font-semibold leading-none text-[#222c47]">{{ item.value }}</div>
                                        </div>
                                        <div class="mt-3 text-[14px] text-[#66728e]">{{ item.label }}</div>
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
                                <div ref="carouselViewport" class="mt-6 w-full overflow-hidden" @mouseenter="isHovered = true" @mouseleave="isHovered = false" @pointermove="onPointerMove" @pointerup="onPointerUp">
                                    <div class="flex gap-4 ease-out" :class="[isDragging ? 'cursor-grabbing select-none transition-none' : 'cursor-pointer', isInstantReset ? 'transition-none' : 'transition-transform duration-500']" :style="{ transform: trackTransform }" @pointerdown="onPointerDown" @transitionend="handleTrackTransitionEnd">
                                        <article v-for="(item, index) in duplicatedWhatIDo" :key="`${item.title}-${index}`" class="flex-none rounded-[18px] border border-[#ebeef5] bg-white px-4 py-5 shadow-[0_4px_18px_rgba(41,54,97,0.04)]" :style="{ width: `${slideWidth}px` }">
                                            <div :class="['flex h-[66px] w-[66px] items-center justify-center rounded-full', item.tone]">
                                                <AppIcon :name="item.icon" class="h-7 w-7" />
                                            </div>
                                            <h3 class="mt-5 text-[22px] font-semibold leading-tight text-[#222b45]">{{ item.title }}</h3>
                                            <p class="mt-4 text-[14px] leading-7 text-[#697590]">{{ item.text }}</p>
                                        </article>
                                    </div>
                                </div>
                            </div>

                            <SkillsExpertiseSection :groups="skillGroups" />
                        </section>

                        <section class="min-w-0 px-7 py-7">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                        <AppIcon name="folder" class="h-4.5 w-4.5" />
                                    </div>
                                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Featured Projects</h2>
                                </div>
                                <a href="/projects" class="text-[15px] font-medium text-[#5d64ff] transition hover:underline">View All →</a>
                            </div>
                            <FeaturedProjectsList
                                :projects="featuredProjects"
                                variant="desktop"
                                @preview="openProjectLightbox($event, featuredProjects)"
                            />

                            <div class="mt-9 border-t border-[#eef1f6] pt-8">
                                <div class="flex items-center justify-between gap-4">
                                    <div class="flex items-center gap-4">
                                        <div class="flex h-9 w-9 items-center justify-center rounded-[10px] bg-[#f1efff] text-[#6a63ff]">
                                            <AppIcon name="doc" class="h-4.5 w-4.5" />
                                        </div>
                                        <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Recent Posts</h2>
                                    </div>
                                    <a href="/blog" class="text-[15px] font-medium text-[#5d64ff] transition hover:underline">View All →</a>
                                </div>
                                <RecentBlogPostsList :posts="recentPosts" variant="desktop" />
                            </div>
                        </section>
                    </div>
                </template>

                <ExperienceSection v-else-if="currentPage === 'experience'" :experiences="experiences" />

                <EducationSection v-else-if="currentPage === 'education'" :education="education" />

                <section v-else-if="currentPage === 'projects'" class="px-4 pb-8 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
                    <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                                <AppIcon name="folder" class="h-5 w-5" />
                            </div>
                            <div>
                                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Projects</h2>
                                <p class="mt-1 text-[14px] text-[#66738f]">All active projects and client work.</p>
                            </div>
                        </div>

                        <div v-if="projectCategories.length > 0" class="flex flex-wrap items-center gap-2">
                            <button
                                v-for="category in ['All', ...projectCategories]"
                                :key="category"
                                type="button"
                                @click="selectedProjectCategory = category"
                                :class="
                                    selectedProjectCategory === category
                                        ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]'
                                        : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]'
                                "
                                class="rounded-full border px-4 py-1.5 text-[13px] font-medium transition"
                            >
                                {{ category }}
                            </button>
                        </div>
                    </div>
                    <FeaturedProjectsList
                        :projects="filteredProjects"
                        variant="grid"
                        :show-featured-badge="true"
                        empty-text="No active projects available yet."
                        @preview="openProjectLightbox($event, filteredProjects)"
                    />
                </section>

                <BlogIndexSection v-else-if="currentPage === 'blog'" :blog-data="blogData || {}" />

                <BlogPostSection v-else-if="currentPage === 'blog-post'" :blog-post-data="blogPostData || {}" :profile="profile" />

                <AiStudioSection
                    v-else-if="currentPage === 'ai-studio'"
                    :ai-studio-data="aiStudioData || {}"
                    @preview="openAiCreativeLightbox"
                />

                <ContactSection v-else-if="currentPage === 'contact'" :profile="profile" :socials="socials" />
            </main>
        </div>

        <div v-if="isMobileMenuOpen" class="fixed inset-0 z-40 xl:hidden" role="dialog" aria-modal="true" aria-label="Navigation menu">
            <div class="fixed inset-0 bg-[#0b1224]/60 backdrop-blur-[2px]" @click="closeMobileMenu"></div>
            <aside class="fixed inset-y-0 right-0 z-50 w-[300px] max-w-[85vw] overflow-y-auto bg-[linear-gradient(180deg,#10192a_0%,#111a2d_100%)] px-6 py-6 text-white shadow-[-16px_0_40px_rgba(10,16,32,0.4)]">
                <div class="mb-4 flex justify-end">
                    <button
                        type="button"
                        @click="closeMobileMenu"
                        aria-label="Close side menu"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/5 text-white/80 transition hover:bg-white/10 hover:text-white"
                    >
                        <AppIcon name="close" class="h-5 w-5" />
                    </button>
                </div>
                <ProfileSidebarContent
                    :profile="profile"
                    :contacts="contacts"
                    :socials="socials"
                    :nav-items="navItems"
                    :current-page="activeNavPage"
                    :show-menus="true"
                    @close="closeMobileMenu"
                    @preview-avatar="openAvatarLightbox"
                />
            </aside>
        </div>

        <nav class="fixed inset-x-0 bottom-0 z-20 border-t border-[#eceef5] bg-white/95 px-2 pt-1.5 pb-2 shadow-[0_-8px_24px_rgba(34,49,91,0.08)] backdrop-blur xl:hidden">
            <div class="grid grid-cols-5 items-end">
                <template v-for="(slotItems, slotIdx) in [mobileLeftNavItems, null, mobileRightNavItems]" :key="slotIdx">
                    <component
                        :is="profile.resume_url ? 'a' : 'button'"
                        v-if="slotItems === null"
                        :href="profile.resume_url || undefined"
                        :target="profile.resume_url ? '_blank' : undefined"
                        :rel="profile.resume_url ? 'noopener noreferrer' : undefined"
                        :download="profile.resume_url ? '' : undefined"
                        :type="profile.resume_url ? undefined : 'button'"
                        aria-label="Download CV"
                        class="group flex min-w-0 w-full flex-col items-center justify-end gap-2 px-0.5 pb-1.5 text-center"
                    >
                        <span class="-mt-8 flex h-12 w-12 items-center justify-center rounded-full bg-[linear-gradient(135deg,#6674ff,#4d59e8)] text-white shadow-[0_8px_20px_rgba(91,99,255,0.36)] ring-4 ring-white transition-transform duration-200 group-hover:-translate-y-0.5 group-active:scale-95">
                            <AppIcon name="download" class="h-5 w-5 shrink-0" />
                        </span>
                        <span class="w-full truncate text-[11px] font-semibold text-[#5b63ff] sm:text-[12px]">CV</span>
                    </component>
                    <template v-else>
                        <a
                            v-for="item in slotItems"
                            :key="item.key"
                            :href="item.href"
                            class="flex min-w-0 w-full flex-col items-center justify-center gap-1 rounded-[14px] px-0.5 py-1.5 text-center"
                            :class="activeNavPage === item.key ? 'text-[#5d64ff]' : 'text-[#66738f]'"
                        >
                            <span class="flex h-6 w-6 items-center justify-center">
                                <AppIcon :name="item.icon" class="h-5 w-5 shrink-0" />
                            </span>
                            <span class="w-full truncate text-[11px] font-medium sm:text-[12px]">{{ item.label }}</span>
                        </a>
                    </template>
                </template>
            </div>
        </nav>
        <ImageLightbox
            :open="lightboxState.open"
            :variant="lightboxState.variant"
            :src="lightboxState.src"
            :alt="lightboxState.alt"
            :title="lightboxState.title"
            :subtitle="lightboxState.subtitle"
            :category="lightboxState.category"
            :link="lightboxState.link"
            :current-index="lightboxState.index"
            :total-count="lightboxState.items.length"
            @close="closeLightbox"
            @prev="stepLightbox(-1)"
            @next="stepLightbox(1)"
        />
    </div>
</template>
