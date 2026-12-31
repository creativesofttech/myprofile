<script setup>
import { computed, onBeforeUnmount, ref, watch } from 'vue';
import AppIcon from './AppIcon.vue';
import PaginationBar from './PaginationBar.vue';

const props = defineProps({
    aiStudioData: {
        type: Object,
        default: () => ({
            socialPosts: [],
            snippets: [],
        }),
    },
});

const emit = defineEmits(['preview']);

const socialSectionRef = ref(null);
const snippetsSectionRef = ref(null);
const activeTab = ref('all');
const selectedSocialFormat = ref('All');
const selectedSnippetCategory = ref('All');
const searchQuery = ref('');
const copiedId = ref(null);
const promptCopied = ref(false);
const activePromptModal = ref(null);
const socialPerPage = 6;
const snippetPerPage = 4;
const socialPage = ref(1);
const snippetPage = ref(1);

const socialPosts = computed(() => (Array.isArray(props.aiStudioData?.socialPosts) ? props.aiStudioData.socialPosts : []));
const snippets = computed(() => (Array.isArray(props.aiStudioData?.snippets) ? props.aiStudioData.snippets : []));

const socialFormats = computed(() => {
    const types = Array.from(new Set(socialPosts.value.map((item) => item.post_type).filter(Boolean)));

    return ['All', ...types];
});

const snippetCategories = computed(() => {
    const cats = Array.from(new Set(snippets.value.map((item) => item.category).filter(Boolean)));

    return ['All', ...cats];
});

const filteredSocialPosts = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();

    return socialPosts.value.filter((post) => {
        if (selectedSocialFormat.value !== 'All' && post.post_type !== selectedSocialFormat.value) {
            return false;
        }

        if (q !== '') {
            const haystack = [post.title, post.client_name, post.handle, post.post_type, post.caption, ...(post.tools_used || [])]
                .join(' ')
                .toLowerCase();

            return haystack.includes(q);
        }

        return true;
    });
});

const filteredSnippets = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();

    return snippets.value.filter((snippet) => {
        if (selectedSnippetCategory.value !== 'All' && snippet.category !== selectedSnippetCategory.value) {
            return false;
        }

        if (q !== '') {
            const haystack = [snippet.title, snippet.category, snippet.language, snippet.summary, snippet.code]
                .join(' ')
                .toLowerCase();

            return haystack.includes(q);
        }

        return true;
    });
});

const showSocialSection = computed(() => activeTab.value === 'all' || activeTab.value === 'social');
const showSnippetsSection = computed(() => activeTab.value === 'all' || activeTab.value === 'snippets');

watch([selectedSocialFormat, searchQuery], () => {
    socialPage.value = 1;
});

watch([selectedSnippetCategory, searchQuery], () => {
    snippetPage.value = 1;
});

const safeSocialPage = computed(() => {
    const total = Math.max(1, Math.ceil(filteredSocialPosts.value.length / socialPerPage));

    return Math.min(Math.max(1, socialPage.value), total);
});

const safeSnippetPage = computed(() => {
    const total = Math.max(1, Math.ceil(filteredSnippets.value.length / snippetPerPage));

    return Math.min(Math.max(1, snippetPage.value), total);
});

const paginatedSocialPosts = computed(() => {
    const start = (safeSocialPage.value - 1) * socialPerPage;

    return filteredSocialPosts.value.slice(start, start + socialPerPage);
});

const paginatedSnippets = computed(() => {
    const start = (safeSnippetPage.value - 1) * snippetPerPage;

    return filteredSnippets.value.slice(start, start + snippetPerPage);
});

const goToSocialPage = (page) => {
    socialPage.value = page;
    socialSectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const goToSnippetPage = (page) => {
    snippetPage.value = page;
    snippetsSectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const openSocialPromptModal = (post) => {
    promptCopied.value = false;
    activePromptModal.value = {
        kind: 'social',
        badge: post.post_type || 'Social Creative',
        title: post.title,
        subtitle: [post.client_name, post.handle].filter(Boolean).join(' · '),
        caption: post.caption || '',
        prompt: post.prompt_used || '',
        tools: Array.isArray(post.tools_used) ? post.tools_used : [],
        url: post.instagram_url || '',
        urlLabel: 'View on Instagram ↗',
    };
};

const openSnippetPromptModal = (snippet) => {
    promptCopied.value = false;
    activePromptModal.value = {
        kind: 'snippet',
        badge: [snippet.category, snippet.language ? String(snippet.language).toUpperCase() : ''].filter(Boolean).join(' · '),
        title: snippet.title,
        subtitle: snippet.summary || '',
        caption: '',
        prompt: snippet.prompt_used || '',
        tools: [],
        url: snippet.related_blog_slug ? `/blog/${snippet.related_blog_slug}` : '',
        urlLabel: 'Read Deep-Dive ->',
    };
};

const closePromptModal = () => {
    activePromptModal.value = null;
    promptCopied.value = false;
};

const onPromptModalKeyDown = (event) => {
    if (event.key === 'Escape' && activePromptModal.value) {
        event.preventDefault();
        closePromptModal();
    }
};

let previousBodyOverflow = '';

watch(activePromptModal, (modal) => {
    if (typeof document === 'undefined' || typeof window === 'undefined') {
        return;
    }

    if (modal) {
        previousBodyOverflow = document.body.style.overflow;
        document.body.style.overflow = 'hidden';
        window.addEventListener('keydown', onPromptModalKeyDown);
    } else {
        document.body.style.overflow = previousBodyOverflow;
        window.removeEventListener('keydown', onPromptModalKeyDown);
    }
});

onBeforeUnmount(() => {
    if (typeof document !== 'undefined') {
        document.body.style.overflow = previousBodyOverflow;
    }
    if (typeof window !== 'undefined') {
        window.removeEventListener('keydown', onPromptModalKeyDown);
    }
});

const copyModalPrompt = async () => {
    const promptText = activePromptModal.value?.prompt;
    if (!promptText || typeof navigator === 'undefined') {
        return;
    }

    try {
        await navigator.clipboard.writeText(promptText);
        promptCopied.value = true;
        window.setTimeout(() => {
            promptCopied.value = false;
        }, 2000);
    } catch {
        // Clipboard permission denied; leave state unchanged cleanly.
    }
};

const copySnippet = async (snippet) => {
    if (!snippet?.code || typeof navigator === 'undefined') {
        return;
    }

    try {
        await navigator.clipboard.writeText(snippet.code);
        copiedId.value = snippet.id;
        window.setTimeout(() => {
            if (copiedId.value === snippet.id) {
                copiedId.value = null;
            }
        }, 2000);
    } catch {
        // Clipboard permission denied; leave state unchanged cleanly.
    }
};
</script>

<template>
    <section class="px-4 pb-10 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <div class="flex flex-col gap-5 border-b border-[#eef1f7] pb-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                    <AppIcon name="sparkles" class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">AI Studio</h2>
                    <p class="mt-1 text-[14px] text-[#66738f]">AI-crafted social creatives for real brands &amp; reusable code workflows for developers.</p>
                </div>
            </div>

            <label class="flex h-[44px] w-full items-center gap-2.5 rounded-[14px] border border-[#dce2f0] bg-[#fafbff] px-3.5 text-[#66738f] transition focus-within:border-[#5f67ff] focus-within:bg-white lg:w-[300px]">
                <AppIcon name="search" class="h-4.5 w-4.5 shrink-0" />
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search creatives, handles, snippets..."
                    class="w-full border-0 bg-transparent p-0 text-[14px] text-[#1f2a44] outline-none placeholder:text-[#8c96ad]"
                >
            </label>
        </div>

        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div class="inline-flex flex-wrap gap-2">
                <button
                    type="button"
                    @click="activeTab = 'all'"
                    :class="activeTab === 'all' ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]' : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]'"
                    class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-[13px] font-medium transition"
                >
                    <span>All Showcase</span>
                    <span :class="activeTab === 'all' ? 'bg-white/20 text-white' : 'bg-[#f1f3fa] text-[#5e6b88]'" class="rounded-full px-2 py-0.5 text-[11px]">
                        {{ socialPosts.length + snippets.length }}
                    </span>
                </button>
                <button
                    type="button"
                    @click="activeTab = 'social'"
                    :class="activeTab === 'social' ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]' : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]'"
                    class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-[13px] font-medium transition"
                >
                    <span>Instagram Creatives</span>
                    <span :class="activeTab === 'social' ? 'bg-white/20 text-white' : 'bg-[#f1f3fa] text-[#5e6b88]'" class="rounded-full px-2 py-0.5 text-[11px]">
                        {{ socialPosts.length }}
                    </span>
                </button>
                <button
                    type="button"
                    @click="activeTab = 'snippets'"
                    :class="activeTab === 'snippets' ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]' : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]'"
                    class="inline-flex items-center gap-2 rounded-full border px-4 py-1.5 text-[13px] font-medium transition"
                >
                    <span>Dev Snippets</span>
                    <span :class="activeTab === 'snippets' ? 'bg-white/20 text-white' : 'bg-[#f1f3fa] text-[#5e6b88]'" class="rounded-full px-2 py-0.5 text-[11px]">
                        {{ snippets.length }}
                    </span>
                </button>
            </div>
        </div>

        <div v-if="showSocialSection" ref="socialSectionRef" class="mt-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-[20px] font-semibold text-[#1e2944]">AI Client Social Creatives</h3>
                    <p class="mt-1 text-[14px] text-[#66738f]">Instagram campaigns, promo carousels, and branded graphics created for real clients. Click any visual to inspect full-size.</p>
                </div>
                <div v-if="socialFormats.length > 2" class="flex flex-wrap gap-1.5">
                    <button
                        v-for="format in socialFormats"
                        :key="format"
                        type="button"
                        @click="selectedSocialFormat = format"
                        :class="selectedSocialFormat === format ? 'border-[#5f67ff] bg-[#5f67ff] text-white' : 'border-[#e4e8f3] bg-[#fafbff] text-[#52607d] hover:border-[#5f67ff]/40'"
                        class="rounded-full border px-3 py-1 text-[12px] font-medium transition"
                    >
                        {{ format }}
                    </button>
                </div>
            </div>

            <div
                v-if="filteredSocialPosts.length === 0"
                class="mt-5 rounded-[22px] border border-dashed border-[#dce2f0] bg-[#fafbff] p-8 text-center text-[14px] text-[#66738f]"
            >
                No matching Instagram creatives found.
            </div>

            <div v-else class="mt-5 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                <article
                    v-for="post in paginatedSocialPosts"
                    :key="post.id"
                    class="flex h-full flex-col overflow-hidden rounded-[22px] border border-[#eceef5] bg-white shadow-[0_8px_24px_rgba(39,52,93,0.05)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfd6ee] hover:shadow-[0_14px_30px_rgba(39,52,93,0.09)]"
                >
                    <button
                        v-if="post.image_url"
                        type="button"
                        :aria-label="`Preview ${post.title}`"
                        class="group relative aspect-[4/5] w-full cursor-zoom-in overflow-hidden bg-[#121a31] text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[#5f67ff]"
                        @click="emit('preview', post, filteredSocialPosts)"
                    >
                        <img
                            :src="post.image_url"
                            :alt="post.title"
                            loading="lazy"
                            class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                        >
                        <span class="absolute top-3 left-3 rounded-full bg-[#0f172a]/80 px-2.5 py-1 text-[11px] font-semibold text-white backdrop-blur-xs">
                            {{ post.post_type }}
                        </span>
                        <span class="pointer-events-none absolute right-3 bottom-3 inline-flex h-7 w-7 items-center justify-center rounded-full bg-[#0f172a]/75 text-white opacity-0 shadow-sm backdrop-blur-xs transition-opacity duration-200 group-hover:opacity-100">
                            <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <polyline points="15 3 21 3 21 9" />
                                <polyline points="9 21 3 21 3 15" />
                                <line x1="21" y1="3" x2="14" y2="10" />
                                <line x1="3" y1="21" x2="10" y2="14" />
                            </svg>
                        </span>
                    </button>

                    <div class="flex flex-1 flex-col p-5">
                        <h4 class="line-clamp-2 min-h-[46px] text-[17px] font-semibold leading-[1.35] text-[#1e2944]">{{ post.title }}</h4>

                        <div class="mt-2 flex flex-wrap items-center gap-2 text-[13px]">
                            <span class="font-medium text-[#4b587c]">{{ post.client_name }}</span>
                            <a
                                :href="post.instagram_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 rounded-full bg-[#f1efff] px-2.5 py-0.5 text-[12px] font-semibold text-[#5f67ff] transition hover:bg-[#5f67ff] hover:text-white"
                            >
                                <AppIcon name="instagram" class="h-3 w-3" />
                                <span>{{ post.handle }}</span>
                            </a>
                        </div>

                        <p v-if="post.caption" class="mt-2.5 line-clamp-2 text-[13.5px] leading-relaxed text-[#66738f]">
                            {{ post.caption }}
                        </p>

                        <div v-if="post.tools_used && post.tools_used.length" class="mt-3 mb-4 flex flex-wrap gap-1.5">
                            <span
                                v-for="tool in post.tools_used"
                                :key="tool"
                                class="rounded-[7px] bg-[#f4f6fc] px-2 py-0.5 text-[11px] font-medium text-[#52607d]"
                            >
                                {{ tool }}
                            </span>
                        </div>
                        <div v-else class="mb-4"></div>

                        <div class="mt-auto flex items-center justify-between gap-2 border-t border-[#f0f2f8] pt-3.5 text-[13px]">
                            <button
                                v-if="post.prompt_used"
                                type="button"
                                @click="openSocialPromptModal(post)"
                                class="rounded-md px-1 py-0.5 font-medium text-[#52607d] transition hover:text-[#5f67ff] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#5f67ff]/45"
                            >
                                Prompt Notes
                            </button>
                            <span v-else></span>

                            <a
                                :href="post.instagram_url"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex items-center gap-1 font-semibold text-[#5f67ff] transition hover:underline"
                            >
                                <span>View on Instagram</span>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </div>
                </article>
            </div>

            <PaginationBar
                :total-items="filteredSocialPosts.length"
                :per-page="socialPerPage"
                :current-page="safeSocialPage"
                item-label="creatives"
                aria-label="Social creatives pagination"
                @update:current-page="goToSocialPage"
            />
        </div>

        <div v-if="showSnippetsSection" ref="snippetsSectionRef" class="mt-10">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-[20px] font-semibold text-[#1e2944]">AI Dev Snippets &amp; Prompt Patterns</h3>
                    <p class="mt-1 text-[14px] text-[#66738f]">Production-tested Laravel, Vue, Node, and JSON prompt snippets ready for developers to copy and adapt.</p>
                </div>
                <div v-if="snippetCategories.length > 2" class="flex flex-wrap gap-1.5">
                    <button
                        v-for="cat in snippetCategories"
                        :key="cat"
                        type="button"
                        @click="selectedSnippetCategory = cat"
                        :class="selectedSnippetCategory === cat ? 'border-[#5f67ff] bg-[#5f67ff] text-white' : 'border-[#e4e8f3] bg-[#fafbff] text-[#52607d] hover:border-[#5f67ff]/40'"
                        class="rounded-full border px-3 py-1 text-[12px] font-medium transition"
                    >
                        {{ cat }}
                    </button>
                </div>
            </div>

            <div
                v-if="filteredSnippets.length === 0"
                class="mt-5 rounded-[22px] border border-dashed border-[#dce2f0] bg-[#fafbff] p-8 text-center text-[14px] text-[#66738f]"
            >
                No matching developer snippets found.
            </div>

            <div v-else class="mt-5 grid gap-6 lg:grid-cols-2">
                <article
                    v-for="snippet in paginatedSnippets"
                    :key="snippet.id"
                    class="flex h-full flex-col overflow-hidden rounded-[22px] border border-[#eceef5] bg-white p-5 shadow-[0_8px_24px_rgba(39,52,93,0.05)]"
                >
                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="rounded-full bg-[#eef0ff] px-3 py-1 text-[11px] font-semibold text-[#5f67ff]">
                                {{ snippet.category }}
                            </span>
                            <span class="rounded-full border border-[#e4e8f3] bg-[#fafbff] px-2.5 py-0.5 text-[11px] font-semibold uppercase text-[#52607d]">
                                {{ snippet.language }}
                            </span>
                        </div>
                        <button
                            type="button"
                            @click="copySnippet(snippet)"
                            class="inline-flex h-8 items-center gap-1.5 rounded-[10px] border border-[#e4e8f3] bg-[#fafbff] px-3 text-[12px] font-semibold text-[#314066] transition hover:border-[#5f67ff] hover:text-[#5f67ff]"
                        >
                            <span>{{ copiedId === snippet.id ? 'Copied!' : 'Copy Code' }}</span>
                        </button>
                    </div>

                    <h4 class="mt-3 text-[18px] font-semibold leading-snug text-[#1e2944]">{{ snippet.title }}</h4>
                    <p class="mt-1.5 text-[13.5px] leading-relaxed text-[#66738f]">{{ snippet.summary }}</p>

                    <div class="mt-4 flex-1 overflow-hidden rounded-[14px] border border-[#1d2846] bg-[#0f172a]">
                        <pre class="max-h-[260px] overflow-x-auto overflow-y-auto p-4 font-mono text-[12.5px] leading-relaxed text-[#e2e8f0]"><code>{{ snippet.code }}</code></pre>
                    </div>

                    <div class="mt-3.5 flex flex-wrap items-center justify-between gap-2 text-[12.5px]">
                        <button
                            v-if="snippet.prompt_used"
                            type="button"
                            @click="openSnippetPromptModal(snippet)"
                            class="rounded-md px-1 py-0.5 font-medium text-[#52607d] transition hover:text-[#5f67ff] focus:outline-none focus-visible:ring-2 focus-visible:ring-[#5f67ff]/45"
                        >
                            View Prompt Used
                        </button>
                        <span v-else></span>

                        <a
                            v-if="snippet.related_blog_slug"
                            :href="`/blog/${snippet.related_blog_slug}`"
                            class="inline-flex items-center gap-1 font-semibold text-[#5f67ff] transition hover:underline"
                        >
                            <span>Read Deep-Dive</span>
                            <span aria-hidden="true">-></span>
                        </a>
                    </div>
                </article>
            </div>

            <PaginationBar
                :total-items="filteredSnippets.length"
                :per-page="snippetPerPage"
                :current-page="safeSnippetPage"
                item-label="snippets"
                aria-label="Dev snippets pagination"
                @update:current-page="goToSnippetPage"
            />
        </div>

        <div class="mt-10 flex flex-col items-start justify-between gap-4 rounded-[22px] border border-[#e6e9f5] bg-[linear-gradient(135deg,#f8f9ff_0%,#eef1ff_100%)] p-6 sm:flex-row sm:items-center">
            <div>
                <p class="text-[12px] font-semibold uppercase tracking-[0.22em] text-[#5f67ff]">Need AI in Your Stack or Campaigns?</p>
                <p class="mt-1 text-[16px] font-semibold text-[#1e2944]">Looking for AI-powered social creatives or full-stack LLM automation for your product?</p>
            </div>
            <a
                href="/contact"
                class="inline-flex h-[44px] shrink-0 items-center justify-center rounded-[14px] bg-[#5f67ff] px-5 text-[14px] font-semibold text-white shadow-[0_10px_22px_rgba(95,103,255,0.25)] transition hover:brightness-110"
            >
                Let's Collaborate
            </a>
        </div>

        <Teleport to="body">
            <Transition
                enter-active-class="transition duration-200 ease-out"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="activePromptModal"
                    role="dialog"
                    aria-modal="true"
                    :aria-label="activePromptModal.title"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-[#0b1224]/80 p-4 backdrop-blur-sm"
                    @click.self="closePromptModal"
                >
                    <div class="relative flex max-h-[88vh] w-full max-w-[640px] flex-col overflow-hidden rounded-[22px] border border-white/15 bg-[#121b33] text-white shadow-[0_28px_80px_rgba(0,0,0,0.6)]">
                        <div class="flex items-start justify-between gap-4 border-b border-white/10 bg-[#16213d] px-5 py-4 sm:px-6">
                            <div class="min-w-0 flex-1">
                                <span v-if="activePromptModal.badge" class="inline-flex rounded-full border border-indigo-400/30 bg-indigo-500/20 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-200">
                                    {{ activePromptModal.badge }}
                                </span>
                                <h3 class="mt-2 text-[18px] font-bold leading-snug text-white">
                                    {{ activePromptModal.title }}
                                </h3>
                                <p v-if="activePromptModal.subtitle" class="mt-1 text-[13px] text-slate-300">
                                    {{ activePromptModal.subtitle }}
                                </p>
                            </div>
                            <button
                                type="button"
                                aria-label="Close prompt popup"
                                class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8e95ff]"
                                @click="closePromptModal"
                            >
                                <AppIcon name="close" class="h-4 w-4" />
                            </button>
                        </div>

                        <div class="space-y-4 overflow-y-auto px-5 py-5 sm:px-6">
                            <div v-if="activePromptModal.caption" class="rounded-[14px] border border-white/10 bg-white/[0.04] p-4">
                                <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#a5b0ff]">Caption / Hook</p>
                                <p class="mt-1.5 whitespace-pre-line text-[14px] leading-relaxed text-slate-200">
                                    {{ activePromptModal.caption }}
                                </p>
                            </div>

                            <div class="rounded-[14px] border border-indigo-400/20 bg-[#0d1528] p-4">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-[#a5b0ff]">
                                        {{ activePromptModal.kind === 'social' ? 'Prompt & Workflow Notes' : 'Prompt Pattern Used' }}
                                    </p>
                                    <button
                                        type="button"
                                        @click="copyModalPrompt"
                                        class="inline-flex h-7 items-center rounded-[8px] border border-white/15 bg-white/10 px-2.5 text-[11px] font-semibold text-white transition hover:bg-white/20"
                                    >
                                        {{ promptCopied ? 'Copied!' : 'Copy Prompt' }}
                                    </button>
                                </div>
                                <p class="mt-2.5 whitespace-pre-line text-[14px] leading-relaxed text-slate-100">
                                    {{ activePromptModal.prompt }}
                                </p>
                            </div>

                            <div v-if="activePromptModal.tools && activePromptModal.tools.length" class="flex flex-wrap gap-2">
                                <span
                                    v-for="tool in activePromptModal.tools"
                                    :key="tool"
                                    class="rounded-full border border-white/10 bg-white/[0.06] px-3 py-1 text-[12px] font-medium text-slate-200"
                                >
                                    {{ tool }}
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 border-t border-white/10 bg-[#16213d] px-5 py-3.5 sm:px-6">
                            <a
                                v-if="activePromptModal.url"
                                :href="activePromptModal.url"
                                :target="activePromptModal.kind === 'social' ? '_blank' : undefined"
                                :rel="activePromptModal.kind === 'social' ? 'noopener noreferrer' : undefined"
                                class="text-[13px] font-semibold text-[#9aa4ff] transition hover:underline"
                            >
                                {{ activePromptModal.urlLabel }}
                            </a>
                            <span v-else></span>

                            <button
                                type="button"
                                @click="closePromptModal"
                                class="inline-flex h-9 items-center justify-center rounded-[10px] border border-white/15 bg-white/10 px-4 text-[13px] font-medium text-white transition hover:bg-white/20"
                            >
                                Close
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </Teleport>
    </section>
</template>
