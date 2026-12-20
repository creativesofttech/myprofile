<script setup>
import { computed, ref } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    blogPostData: {
        type: Object,
        default: () => ({}),
    },
    profile: {
        type: Object,
        default: () => ({}),
    },
});

const post = computed(() => props.blogPostData?.post || {});
const toc = computed(() => Array.isArray(props.blogPostData?.toc) ? props.blogPostData.toc : []);
const prev = computed(() => props.blogPostData?.prev || null);
const next = computed(() => props.blogPostData?.next || null);
const related = computed(() => Array.isArray(props.blogPostData?.related) ? props.blogPostData.related : []);
const recent = computed(() => Array.isArray(props.blogPostData?.recent) ? props.blogPostData.recent : []);
const categories = computed(() => Array.isArray(props.blogPostData?.categories) ? props.blogPostData.categories : []);

const sidebarSearch = ref('');
const submitSidebarSearch = () => {
    const q = sidebarSearch.value.trim();
    window.location.href = q ? `/blog?search=${encodeURIComponent(q)}` : '/blog';
};
</script>

<template>
    <section class="px-4 pb-10 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <a href="/blog" class="inline-flex items-center gap-2 text-[14px] font-medium text-[#5f67ff] transition hover:underline">
            <AppIcon name="arrow-left" class="h-4 w-4" />
            <span>Back to all articles</span>
        </a>

        <div class="mt-6 grid gap-8 xl:grid-cols-[minmax(0,1fr)_280px]">
            <article class="min-w-0">
                <div v-if="post.categories && post.categories.length" class="flex flex-wrap gap-2">
                    <a
                        v-for="cat in post.categories"
                        :key="cat.id"
                        :href="`/blog?category=${encodeURIComponent(cat.slug)}`"
                        class="rounded-full bg-[#f1efff] px-3 py-1 text-[12px] font-semibold text-[#5f67ff] transition hover:bg-[#e5e2ff]"
                    >
                        {{ cat.name }}
                    </a>
                </div>

                <h1 class="mt-4 text-[26px] font-bold leading-tight text-[#162443] sm:text-[34px]">
                    {{ post.title }}
                </h1>

                <p v-if="post.intro" class="mt-3 text-[16px] leading-relaxed text-[#596682]">
                    {{ post.intro }}
                </p>

                <div class="mt-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#eceef5] pb-5">
                    <div class="flex items-center gap-3">
                        <img
                            v-if="profile.avatar_url"
                            :src="profile.avatar_url"
                            :alt="profile.full_name || 'Author'"
                            class="h-10 w-10 rounded-full object-cover"
                        >
                        <div v-else class="flex h-10 w-10 items-center justify-center rounded-full bg-[#151e34] text-[14px] font-semibold text-white">
                            {{ profile.initial || 'R' }}
                        </div>
                        <div>
                            <p class="text-[14px] font-semibold text-[#1f2a44]">{{ profile.full_name || 'MD Rukhumuddin' }}</p>
                            <p class="text-[12px] text-[#6d7993]">{{ profile.title || 'Full Stack Developer' }}</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 text-[13px] text-[#66738f]">
                        <span v-if="post.published_date" class="inline-flex items-center gap-1.5">
                            <AppIcon name="calendar" class="h-4 w-4" />
                            <time :datetime="post.published_iso || undefined">{{ post.published_date }}</time>
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <AppIcon name="clock" class="h-4 w-4" />
                            <span>{{ post.read_minutes || 1 }} min read</span>
                        </span>
                    </div>
                </div>

                <div v-if="post.featured_image_url" class="mt-7 aspect-[16/9] overflow-hidden rounded-[20px] bg-[#151e34]">
                    <img :src="post.featured_image_url" :alt="post.title" class="h-full w-full object-cover">
                </div>

                <div class="prose-blog mt-7" v-html="post.content_html"></div>

                <div v-if="post.tags && post.tags.length" class="mt-8 flex flex-wrap items-center gap-2 border-t border-[#eceef5] pt-6">
                    <span class="mr-1 text-[13px] font-semibold text-[#1f2a44]">Tags:</span>
                    <a
                        v-for="tag in post.tags"
                        :key="tag.id"
                        :href="`/blog?tag=${encodeURIComponent(tag.slug)}`"
                        class="rounded-full bg-[#f3f5fc] px-3 py-1 text-[12px] font-medium text-[#5964ff] transition hover:bg-[#5f67ff] hover:text-white"
                    >
                        #{{ tag.name }}
                    </a>
                </div>

                <div v-if="prev || next" class="mt-8 grid gap-4 sm:grid-cols-2">
                    <a
                        v-if="prev"
                        :href="`/blog/${prev.slug}`"
                        class="group flex items-center gap-3 rounded-[16px] border border-[#eceef5] bg-[#fafbff] p-4 transition hover:border-[#5f67ff]/50 hover:bg-white"
                    >
                        <AppIcon name="arrow-left" class="h-4.5 w-4.5 shrink-0 text-[#5f67ff]" />
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#7b87a1]">Previous Article</p>
                            <p class="mt-1 truncate text-[14px] font-semibold text-[#1f2a44] group-hover:text-[#5f67ff]">{{ prev.title }}</p>
                        </div>
                    </a>

                    <a
                        v-if="next"
                        :href="`/blog/${next.slug}`"
                        class="group flex items-center justify-end gap-3 rounded-[16px] border border-[#eceef5] bg-[#fafbff] p-4 text-right transition hover:border-[#5f67ff]/50 hover:bg-white sm:col-start-2"
                    >
                        <div class="min-w-0">
                            <p class="text-[11px] font-medium uppercase tracking-wider text-[#7b87a1]">Next Article</p>
                            <p class="mt-1 truncate text-[14px] font-semibold text-[#1f2a44] group-hover:text-[#5f67ff]">{{ next.title }}</p>
                        </div>
                        <AppIcon name="arrow-right" class="h-4.5 w-4.5 shrink-0 text-[#5f67ff]" />
                    </a>
                </div>
            </article>

            <aside class="space-y-5">
                <form class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5" @submit.prevent="submitSidebarSearch">
                    <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">Search</h3>
                    <div class="mt-3 flex items-center gap-2 rounded-[12px] border border-[#dce2f0] bg-white px-3 py-1.5">
                        <input
                            v-model="sidebarSearch"
                            type="search"
                            placeholder="Search articles..."
                            class="min-w-0 flex-1 border-0 bg-transparent text-[13px] text-[#1f2a44] outline-none placeholder:text-[#8c96ad]"
                        >
                        <button type="submit" aria-label="Search blog" class="inline-flex h-8 w-8 items-center justify-center rounded-[8px] bg-[#5f67ff] text-white">
                            <AppIcon name="search" class="h-4 w-4" />
                        </button>
                    </div>
                </form>

                <div v-if="toc.length" class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5 xl:sticky xl:top-6">
                    <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">On This Page</h3>
                    <ul class="mt-3 space-y-2 text-[13px]">
                        <li v-for="item in toc" :key="item.id">
                            <a :href="`#${item.id}`" class="block text-[#56627d] transition hover:text-[#5f67ff]">
                                {{ item.label }}
                            </a>
                        </li>
                    </ul>
                </div>

                <div v-if="categories.length" class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5">
                    <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">Categories</h3>
                    <ul class="mt-3 space-y-1.5 text-[13px]">
                        <li v-for="cat in categories" :key="cat.id">
                            <a :href="`/blog?category=${encodeURIComponent(cat.slug)}`" class="flex items-center justify-between rounded-[8px] px-2.5 py-1.5 text-[#56627d] transition hover:bg-white hover:text-[#5f67ff]">
                                <span class="truncate">{{ cat.name }}</span>
                                <span class="rounded-full bg-white px-2 py-0.5 text-[11px] text-[#66738f]">{{ cat.count }}</span>
                            </a>
                        </li>
                    </ul>
                </div>

                <div v-if="recent.length" class="rounded-[20px] border border-[#eceef5] bg-[#fafbff] p-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#1f2a44]">Recent Posts</h3>
                        <a href="/blog" class="text-[12px] font-medium text-[#5f67ff] hover:underline">View All</a>
                    </div>
                    <ul class="mt-4 space-y-3.5">
                        <li v-for="item in recent" :key="item.id">
                            <a :href="`/blog/${item.slug}`" class="group flex items-center gap-3">
                                <img
                                    v-if="item.featured_image_url"
                                    :src="item.featured_image_url"
                                    :alt="item.title"
                                    class="h-12 w-14 shrink-0 rounded-[8px] object-cover"
                                >
                                <div v-else class="flex h-12 w-14 shrink-0 items-center justify-center rounded-[8px] bg-[#e9edf7] text-[#66738f]">
                                    <AppIcon name="doc" class="h-4 w-4" />
                                </div>
                                <div class="min-w-0">
                                    <p class="line-clamp-2 text-[13px] font-semibold leading-snug text-[#1f2a44] group-hover:text-[#5f67ff]">{{ item.title }}</p>
                                    <p class="mt-0.5 text-[11px] text-[#7b87a1]">{{ item.published_date }}</p>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </aside>
        </div>

        <div v-if="related.length" class="mt-10 border-t border-[#eceef5] pt-8">
            <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Related Articles</h2>
            <div class="mt-5 grid gap-5 md:grid-cols-3">
                <a
                    v-for="item in related"
                    :key="item.id"
                    :href="`/blog/${item.slug}`"
                    class="group flex flex-col overflow-hidden rounded-[18px] border border-[#eceef5] bg-white shadow-[0_6px_18px_rgba(39,52,93,0.04)] transition hover:-translate-y-0.5 hover:shadow-[0_12px_24px_rgba(39,52,93,0.08)]"
                >
                    <div class="aspect-[16/10] overflow-hidden bg-[#151e34]">
                        <img v-if="item.featured_image_url" :src="item.featured_image_url" :alt="item.title" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                        <div v-else class="flex h-full w-full items-center justify-center text-white/35">
                            <AppIcon name="doc" class="h-8 w-8" />
                        </div>
                    </div>
                    <div class="p-4">
                        <p class="line-clamp-2 text-[15px] font-semibold text-[#1f2a44] group-hover:text-[#5f67ff]">{{ item.title }}</p>
                        <p class="mt-2 text-[12px] text-[#7b87a1]">{{ item.published_date }} · {{ item.read_minutes }} min read</p>
                    </div>
                </a>
            </div>
        </div>
    </section>
</template>
