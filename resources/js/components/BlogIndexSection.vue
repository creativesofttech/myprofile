<script setup>
import { computed, ref, watch } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    blogData: {
        type: Object,
        default: () => ({
            posts: [],
            categories: [],
            tags: [],
            total: 0,
            initialCategory: 'all',
            initialTag: '',
            initialSearch: '',
        }),
    },
});

const blogSectionRef = ref(null);
const selectedCategory = ref(props.blogData?.initialCategory || 'all');
const selectedTag = ref(props.blogData?.initialTag || '');
const searchQuery = ref(props.blogData?.initialSearch || '');
const perPage = 6;
const currentPage = ref(1);

const posts = computed(() => Array.isArray(props.blogData?.posts) ? props.blogData.posts : []);
const categories = computed(() => Array.isArray(props.blogData?.categories) ? props.blogData.categories : []);
const tags = computed(() => Array.isArray(props.blogData?.tags) ? props.blogData.tags : []);

const filteredPosts = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();

    return posts.value.filter((post) => {
        if (selectedCategory.value !== 'all') {
            const hasCat = (post.categories || []).some(
                (c) => c.slug === selectedCategory.value || c.name === selectedCategory.value,
            );
            if (!hasCat) return false;
        }

        if (selectedTag.value !== '') {
            const hasTag = (post.tags || []).some(
                (t) => t.slug === selectedTag.value || t.name === selectedTag.value,
            );
            if (!hasTag) return false;
        }

        if (q !== '') {
            const haystack = [
                post.title,
                post.intro,
                ...(post.categories || []).map((c) => c.name),
                ...(post.tags || []).map((t) => t.name),
            ]
                .join(' ')
                .toLowerCase();
            if (!haystack.includes(q)) return false;
        }

        return true;
    });
});

watch([selectedCategory, selectedTag, searchQuery], () => {
    currentPage.value = 1;
});

const totalPages = computed(() => Math.max(1, Math.ceil(filteredPosts.value.length / perPage)));
const safeCurrentPage = computed(() => Math.min(Math.max(1, currentPage.value), totalPages.value));

const paginatedPosts = computed(() => {
    const start = (safeCurrentPage.value - 1) * perPage;

    return filteredPosts.value.slice(start, start + perPage);
});

const pageRangeStart = computed(() => (filteredPosts.value.length === 0 ? 0 : (safeCurrentPage.value - 1) * perPage + 1));
const pageRangeEnd = computed(() => Math.min(safeCurrentPage.value * perPage, filteredPosts.value.length));

const paginationItems = computed(() => {
    const total = totalPages.value;
    const current = safeCurrentPage.value;

    if (total <= 7) {
        return Array.from({ length: total }, (_, idx) => idx + 1);
    }

    const items = [1];
    const start = Math.max(2, current - 1);
    const end = Math.min(total - 1, current + 1);

    if (start > 2) {
        items.push('...');
    }

    for (let page = start; page <= end; page++) {
        items.push(page);
    }

    if (end < total - 1) {
        items.push('...');
    }

    items.push(total);

    return items;
});

const goToPage = (page) => {
    if (typeof page !== 'number') {
        return;
    }

    const clamped = Math.min(Math.max(1, page), totalPages.value);
    if (clamped === safeCurrentPage.value) {
        return;
    }

    currentPage.value = clamped;
    blogSectionRef.value?.scrollIntoView({ behavior: 'smooth', block: 'start' });
};

const hasActiveFilter = computed(
    () => selectedCategory.value !== 'all' || selectedTag.value !== '' || searchQuery.value.trim() !== '',
);

const resetFilters = () => {
    selectedCategory.value = 'all';
    selectedTag.value = '';
    searchQuery.value = '';
};

const pickCategory = (slug) => {
    selectedCategory.value = slug;
};

const pickTag = (slug) => {
    selectedTag.value = selectedTag.value === slug ? '' : slug;
};
</script>

<template>
    <section ref="blogSectionRef" class="px-4 pb-8 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <div class="flex flex-col gap-5 border-b border-[#eef1f7] pb-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                    <AppIcon name="doc" class="h-5 w-5" />
                </div>
                <div>
                    <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Blog</h2>
                    <p class="mt-1 text-[14px] text-[#66738f]">Technical articles, engineering notes, and full-stack insights.</p>
                </div>
            </div>

            <label class="flex h-[44px] w-full items-center gap-2.5 rounded-[14px] border border-[#dce2f0] bg-[#fafbff] px-3.5 text-[#66738f] transition focus-within:border-[#5f67ff] focus-within:bg-white lg:w-[300px]">
                <AppIcon name="search" class="h-4.5 w-4.5 shrink-0" />
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search articles, topics..."
                    class="w-full border-0 bg-transparent p-0 text-[14px] text-[#1f2a44] outline-none placeholder:text-[#8c96ad]"
                >
            </label>
        </div>

        <div v-if="categories.length > 0" class="mt-5 flex flex-wrap items-center gap-2">
            <button
                type="button"
                @click="pickCategory('all')"
                :class="[
                    'inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[13px] font-medium transition',
                    selectedCategory === 'all'
                        ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]'
                        : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]',
                ]"
            >
                <span>All Topics</span>
                <span :class="selectedCategory === 'all' ? 'bg-white/20 text-white' : 'bg-[#f1f3fa] text-[#5e6b88]'" class="rounded-full px-2 py-0.5 text-[11px]">
                    {{ blogData?.total ?? posts.length }}
                </span>
            </button>

            <button
                v-for="cat in categories"
                :key="cat.id"
                type="button"
                @click="pickCategory(cat.slug)"
                :class="[
                    'inline-flex items-center gap-2 rounded-full border px-3.5 py-1.5 text-[13px] font-medium transition',
                    selectedCategory === cat.slug
                        ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]'
                        : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]',
                ]"
            >
                <span>{{ cat.name }}</span>
                <span :class="selectedCategory === cat.slug ? 'bg-white/20 text-white' : 'bg-[#f1f3fa] text-[#5e6b88]'" class="rounded-full px-2 py-0.5 text-[11px]">
                    {{ cat.count }}
                </span>
            </button>
        </div>

        <div class="mt-7 grid gap-7 lg:grid-cols-[minmax(0,1fr)_270px]">
            <div>
                <div
                    v-if="filteredPosts.length === 0"
                    class="rounded-[22px] border border-dashed border-[#dce2f0] bg-[#fafbff] p-10 text-center"
                >
                    <p class="text-[16px] font-semibold text-[#1f2a44]">
                        {{ posts.length === 0 ? 'No articles published yet' : 'No matching articles found' }}
                    </p>
                    <p class="mt-2 text-[14px] text-[#66738f]">
                        {{ posts.length === 0 ? 'Check back soon for new engineering posts and tutorials.' : 'Try clearing your filters or searching with a different keyword.' }}
                    </p>
                    <button
                        v-if="hasActiveFilter"
                        type="button"
                        @click="resetFilters"
                        class="mt-5 inline-flex h-[40px] items-center justify-center rounded-[12px] border border-[#dce2f0] bg-white px-4 text-[13px] font-medium text-[#5f67ff] transition hover:border-[#5f67ff]"
                    >
                        Reset Filters
                    </button>
                </div>

                <div v-else>
                    <div class="grid gap-6 md:grid-cols-2">
                        <a
                            v-for="post in paginatedPosts"
                            :key="post.id"
                            :href="`/blog/${post.slug}`"
                            class="group flex h-full flex-col overflow-hidden rounded-[22px] border border-[#eceef5] bg-white shadow-[0_8px_24px_rgba(39,52,93,0.05)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfd6ee] hover:shadow-[0_14px_30px_rgba(39,52,93,0.09)]"
                        >
                            <div class="relative aspect-[16/10] overflow-hidden bg-[linear-gradient(135deg,#18223d_0%,#2b3668_100%)]">
                                <img
                                    v-if="post.featured_image_url"
                                    :src="post.featured_image_url"
                                    :alt="post.title"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                >
                                <div v-else class="flex h-full w-full items-center justify-center text-white/35">
                                    <AppIcon name="doc" class="h-12 w-12" />
                                </div>
                                <span
                                    v-if="post.categories && post.categories.length"
                                    class="absolute bottom-3 left-3 rounded-[8px] bg-[#5f67ff] px-2.5 py-1 text-[11px] font-semibold text-white shadow-sm"
                                >
                                    {{ post.categories[0].name }}
                                </span>
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <h3 class="text-[18px] font-semibold leading-snug text-[#1e2944] transition group-hover:text-[#5f67ff]">
                                    {{ post.title }}
                                </h3>
                                <p class="mt-2 line-clamp-2 text-[14px] leading-relaxed text-[#66738f]">
                                    {{ post.intro }}
                                </p>
                                <div class="mt-auto flex items-center gap-4 pt-4 text-[12px] text-[#7b87a1]">
                                    <span class="inline-flex items-center gap-1.5">
                                        <AppIcon name="calendar" class="h-3.5 w-3.5" />
                                        <span>{{ post.published_date }}</span>
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <AppIcon name="clock" class="h-3.5 w-3.5" />
                                        <span>{{ post.read_minutes }} min read</span>
                                    </span>
                                </div>
                            </div>
                        </a>
                    </div>

                    <nav
                        v-if="totalPages > 1"
                        aria-label="Blog pagination"
                        class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-[#eef1f7] pt-6 sm:flex-row"
                    >
                        <p class="text-[13px] text-[#66738f]">
                            Showing <span class="font-semibold text-[#1f2a44]">{{ pageRangeStart }}–{{ pageRangeEnd }}</span> of
                            <span class="font-semibold text-[#1f2a44]">{{ filteredPosts.length }}</span> articles
                        </p>

                        <div class="flex flex-wrap items-center justify-center gap-1.5">
                            <button
                                type="button"
                                :disabled="safeCurrentPage <= 1"
                                @click="goToPage(safeCurrentPage - 1)"
                                class="inline-flex h-9 items-center gap-1.5 rounded-[11px] border border-[#e4e8f3] bg-white px-3 text-[13px] font-medium text-[#4b587c] transition hover:border-[#5f67ff]/50 hover:text-[#5f67ff] disabled:cursor-not-allowed disabled:opacity-45"
                            >
                                <AppIcon name="arrow-left" class="h-3.5 w-3.5" />
                                <span>Prev</span>
                            </button>

                            <template v-for="(item, idx) in paginationItems" :key="`page-${idx}-${item}`">
                                <span
                                    v-if="item === '...'"
                                    class="inline-flex h-9 min-w-[32px] items-center justify-center text-[13px] text-[#8c96ad]"
                                >
                                    ...
                                </span>
                                <button
                                    v-else
                                    type="button"
                                    :aria-current="item === safeCurrentPage ? 'page' : undefined"
                                    @click="goToPage(item)"
                                    :class="[
                                        'inline-flex h-9 min-w-[36px] items-center justify-center rounded-[11px] border px-2.5 text-[13px] font-semibold transition',
                                        item === safeCurrentPage
                                            ? 'border-[#5f67ff] bg-[#5f67ff] text-white shadow-[0_8px_18px_rgba(95,103,255,0.22)]'
                                            : 'border-[#e4e8f3] bg-white text-[#4b587c] hover:border-[#5f67ff]/50 hover:text-[#5f67ff]',
                                    ]"
                                >
                                    {{ item }}
                                </button>
                            </template>

                            <button
                                type="button"
                                :disabled="safeCurrentPage >= totalPages"
                                @click="goToPage(safeCurrentPage + 1)"
                                class="inline-flex h-9 items-center gap-1.5 rounded-[11px] border border-[#e4e8f3] bg-white px-3 text-[13px] font-medium text-[#4b587c] transition hover:border-[#5f67ff]/50 hover:text-[#5f67ff] disabled:cursor-not-allowed disabled:opacity-45"
                            >
                                <span>Next</span>
                                <AppIcon name="arrow-right" class="h-3.5 w-3.5" />
                            </button>
                        </div>
                    </nav>
                </div>
            </div>

            <aside class="space-y-5">
                <div v-if="categories.length > 0" class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5">
                    <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">Categories</h3>
                    <ul class="mt-3.5 space-y-1.5">
                        <li>
                            <button
                                type="button"
                                @click="pickCategory('all')"
                                :class="selectedCategory === 'all' ? 'bg-[#5f67ff]/12 font-semibold text-[#5f67ff]' : 'text-[#4b587c] hover:bg-white'"
                                class="flex w-full items-center justify-between rounded-[10px] px-3 py-2 text-[13px] transition"
                            >
                                <span>All Topics</span>
                                <span class="rounded-full bg-white px-2 py-0.5 text-[11px] text-[#66738f]">{{ blogData?.total ?? posts.length }}</span>
                            </button>
                        </li>
                        <li v-for="cat in categories" :key="cat.id">
                            <button
                                type="button"
                                @click="pickCategory(cat.slug)"
                                :class="selectedCategory === cat.slug ? 'bg-[#5f67ff]/12 font-semibold text-[#5f67ff]' : 'text-[#4b587c] hover:bg-white'"
                                class="flex w-full items-center justify-between rounded-[10px] px-3 py-2 text-[13px] transition"
                            >
                                <span class="truncate">{{ cat.name }}</span>
                                <span class="rounded-full bg-white px-2 py-0.5 text-[11px] text-[#66738f]">{{ cat.count }}</span>
                            </button>
                        </li>
                    </ul>
                </div>

                <div v-if="tags.length > 0" class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5">
                    <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">Popular Tags</h3>
                    <div class="mt-3.5 flex flex-wrap gap-2">
                        <button
                            v-for="tag in tags"
                            :key="tag.id"
                            type="button"
                            @click="pickTag(tag.slug)"
                            :class="selectedTag === tag.slug ? 'border-[#5f67ff] bg-[#5f67ff] text-white' : 'border-[#e4e8f3] bg-white text-[#56627d] hover:border-[#5f67ff] hover:text-[#5f67ff]'"
                            class="rounded-full border px-3 py-1 text-[12px] font-medium transition"
                        >
                            #{{ tag.name }}
                        </button>
                    </div>
                </div>
            </aside>
        </div>
    </section>
</template>
