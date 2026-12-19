<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    posts: {
        type: Array,
        default: () => [],
    },
    variant: {
        type: String,
        default: 'desktop',
        validator: (value) => ['desktop', 'mobile'].includes(value),
    },
});
</script>

<template>
    <div :class="variant === 'desktop' ? 'mt-6 space-y-5' : 'mt-6 space-y-4'">
        <div
            v-if="posts.length === 0"
            class="rounded-[18px] border border-dashed border-[#dce2f0] bg-[#fafbff] px-6 py-8 text-center text-[14px] text-[#66738f]"
        >
            No articles published yet.
        </div>

        <a
            v-for="post in posts"
            :key="post.id ?? post.slug"
            :href="`/blog/${post.slug}`"
            :class="
                variant === 'desktop'
                    ? 'group grid items-center gap-4 rounded-[20px] border border-[#eceef5] bg-white p-3.5 shadow-[0_6px_20px_rgba(39,52,93,0.04)] transition duration-200 hover:-translate-y-0.5 hover:border-[#cfd6ee] hover:shadow-[0_12px_26px_rgba(39,52,93,0.08)] sm:grid-cols-[176px_minmax(0,1fr)]'
                    : 'group block overflow-hidden rounded-[20px] border border-[#eceef5] bg-white p-3.5 shadow-[0_6px_20px_rgba(39,52,93,0.04)] transition hover:border-[#cfd6ee] sm:grid sm:grid-cols-[42%_minmax(0,1fr)] sm:items-center sm:gap-4'
            "
        >
            <div class="relative aspect-[16/9] overflow-hidden rounded-[14px] bg-[linear-gradient(135deg,#18223d_0%,#2b3668_100%)]">
                <img
                    v-if="post.featured_image_url"
                    :src="post.featured_image_url"
                    :alt="post.title"
                    loading="lazy"
                    class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                >
                <div v-else class="flex h-full w-full items-center justify-center text-white/35">
                    <AppIcon name="doc" class="h-8 w-8" />
                </div>
                <span
                    v-if="post.categories && post.categories.length"
                    class="absolute bottom-2 left-2 rounded-[7px] bg-[#5f67ff]/95 px-2 py-0.5 text-[10px] font-semibold text-white"
                >
                    {{ post.categories[0].name }}
                </span>
            </div>

            <div :class="variant === 'desktop' ? 'min-w-0' : 'mt-3 min-w-0 sm:mt-0'">
                <h3 class="line-clamp-2 text-[16px] font-semibold leading-snug text-[#202b46] transition group-hover:text-[#5f67ff]">
                    {{ post.title }}
                </h3>
                <p v-if="post.intro" class="mt-1.5 line-clamp-2 text-[13px] leading-relaxed text-[#66738f]">
                    {{ post.intro }}
                </p>
                <div class="mt-2.5 flex flex-wrap items-center gap-3 text-[12px] text-[#7b87a1]">
                    <span v-if="post.published_date" class="inline-flex items-center gap-1">
                        <AppIcon name="calendar" class="h-3.5 w-3.5" />
                        <span>{{ post.published_date }}</span>
                    </span>
                    <span class="inline-flex items-center gap-1">
                        <AppIcon name="clock" class="h-3.5 w-3.5" />
                        <span>{{ post.read_minutes || 1 }} min read</span>
                    </span>
                </div>
            </div>
        </a>
    </div>
</template>
