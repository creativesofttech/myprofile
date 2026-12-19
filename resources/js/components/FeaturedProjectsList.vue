<script setup>
defineProps({
    projects: {
        type: Array,
        default: () => [],
    },
    variant: {
        type: String,
        default: 'desktop',
        validator: (value) => ['desktop', 'mobile', 'grid'].includes(value),
    },
    showFeaturedBadge: {
        type: Boolean,
        default: false,
    },
    emptyText: {
        type: String,
        default: 'No featured projects available yet.',
    },
});

const SCROLL_SPEED = 520;

const applyPreviewScroll = (event, active) => {
    if (event.pointerType && event.pointerType !== 'mouse') {
        return;
    }

    const viewport = event.currentTarget?.querySelector('[data-scroll-viewport]');
    const image = event.currentTarget?.querySelector('[data-scroll-img]');

    if (!viewport || !image) {
        return;
    }

    const distance = Math.max(0, image.offsetHeight - viewport.clientHeight);
    if (active && (window.matchMedia('(prefers-reduced-motion: reduce)').matches || distance < 4)) {
        return;
    }

    const duration = active
        ? Math.min(5, Math.max(2, distance / SCROLL_SPEED))
        : Math.min(1.6, Math.max(0.7, distance / (SCROLL_SPEED * 3)));

    image.style.transitionDuration = `${duration}s`;
    image.style.transform = active ? `translate3d(0, ${-distance}px, 0)` : 'translate3d(0, 0, 0)';
};
</script>

<template>
    <div
        :class="
            variant === 'grid'
                ? 'mt-7 grid gap-6 md:grid-cols-2'
                : variant === 'desktop'
                    ? 'mt-7 space-y-7'
                    : 'mt-6 space-y-5'
        "
    >
        <div
            v-if="projects.length === 0"
            :class="variant === 'grid' ? 'md:col-span-2' : ''"
            class="rounded-[18px] border border-dashed border-[#dce2f0] bg-[#fafbff] px-6 py-10 text-center text-[15px] text-[#66738f]"
        >
            {{ emptyText }}
        </div>

        <article
            v-for="project in projects"
            :key="project.id ?? project.title"
            :class="
                variant === 'grid'
                    ? 'overflow-hidden rounded-[22px] border border-[#eceef5] bg-white p-5 shadow-[0_8px_24px_rgba(39,52,93,0.05)]'
                    : variant === 'desktop'
                        ? 'grid gap-5 md:grid-cols-[202px_1fr]'
                        : 'rounded-[22px] border border-[#eceef5] bg-white p-4 shadow-[0_8px_24px_rgba(39,52,93,0.05)] sm:grid sm:grid-cols-[44%_1fr] sm:gap-5'
            "
        >
            <div
                v-if="variant === 'desktop'"
                class="rounded-[16px] border border-[#e9edf7] bg-white p-2 shadow-[0_4px_18px_rgba(39,52,93,0.04)]"
                @pointerenter="applyPreviewScroll($event, true)"
                @pointerleave="applyPreviewScroll($event, false)"
            >
                <div
                    data-scroll-viewport
                    class="relative h-[118px] overflow-hidden rounded-[12px] bg-[linear-gradient(135deg,#0d1930,#24365f_52%,#1d2e57)]"
                >
                    <img
                        v-if="project.featured_image_url"
                        data-scroll-img
                        :src="project.featured_image_url"
                        :alt="project.title"
                        loading="lazy"
                        class="block h-auto min-h-full w-full object-cover object-top transition-transform ease-in-out will-change-transform"
                    >
                    <div v-else class="flex h-full items-center justify-center p-3">
                        <div class="flex h-full w-full items-center justify-center rounded-[10px] border border-white/8 bg-white/4">
                            <div class="grid w-full grid-cols-4 gap-2 px-4">
                                <span v-for="i in 12" :key="i" class="h-5 rounded-[6px] bg-white/10"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                v-else
                class="overflow-hidden rounded-[16px] bg-[linear-gradient(135deg,#0d1930,#24365f_52%,#1d2e57)]"
                @pointerenter="applyPreviewScroll($event, true)"
                @pointerleave="applyPreviewScroll($event, false)"
            >
                <div
                    data-scroll-viewport
                    :class="variant === 'grid' ? 'aspect-[16/10]' : 'h-[160px] sm:h-full'"
                    class="relative overflow-hidden"
                >
                    <img
                        v-if="project.featured_image_url"
                        data-scroll-img
                        :src="project.featured_image_url"
                        :alt="project.title"
                        loading="lazy"
                        class="block h-auto min-h-full w-full object-cover object-top transition-transform ease-in-out will-change-transform"
                    >
                    <div
                        v-else
                        class="flex h-full items-center justify-center p-3"
                    >
                        <div class="flex h-full w-full items-center justify-center rounded-[12px] border border-white/8 bg-white/4">
                            <div class="grid w-full grid-cols-4 gap-2 px-4">
                                <span v-for="i in 12" :key="i" class="h-5 rounded-[6px] bg-white/10"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div :class="variant === 'grid' ? 'pt-4' : variant === 'desktop' ? 'pt-1' : 'pt-4 sm:pt-1'">
                <div class="flex items-start justify-between gap-3">
                    <h3 class="text-[22px] font-semibold text-[#202b46]">
                        <a
                            v-if="project.url"
                            :href="project.url"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="transition hover:text-[#5d64ff]"
                        >
                            {{ project.title }}
                        </a>
                        <span v-else>{{ project.title }}</span>
                    </h3>
                    <div class="flex shrink-0 flex-wrap items-center justify-end gap-1.5">
                        <span
                            v-if="project.category"
                            class="rounded-full border border-[#e3e7f3] bg-[#f8f9fd] px-2.5 py-1 text-[11px] font-medium text-[#52607d]"
                        >
                            {{ project.category }}
                        </span>
                        <span
                            v-if="showFeaturedBadge && project.featured"
                            class="rounded-full bg-[#eef0ff] px-3 py-1 text-[12px] font-medium text-[#5d64ff]"
                        >
                            Featured
                        </span>
                    </div>
                </div>

                <div class="mt-2.5 flex items-center gap-2.5 text-[15px] text-[#66738f]">
                    <img
                        v-if="project.client_logo_url"
                        :src="project.client_logo_url"
                        :alt="project.client"
                        class="h-6 w-6 shrink-0 rounded-full border border-[#e9edf7] bg-white object-contain p-0.5"
                    >
                    <span>{{ project.client }}</span>
                </div>

                <a
                    v-if="project.url"
                    :href="project.url"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="mt-1.5 inline-flex items-center gap-1 text-[13px] font-medium text-[#5d64ff] hover:underline"
                >
                    <span>{{ project.url }}</span>
                </a>

                <div class="mt-4 flex flex-wrap gap-2.5">
                    <span
                        v-for="tag in project.tech_stack"
                        :key="tag"
                        :class="
                            variant === 'desktop'
                                ? 'rounded-[8px] bg-[#f4f1ff] px-3 py-1.5 text-[13px] text-[#7364ff]'
                                : 'rounded-[10px] bg-[#f4f1ff] px-3 py-1.5 text-[14px] text-[#7364ff]'
                        "
                    >
                        {{ tag }}
                    </span>
                </div>
            </div>
        </article>
    </div>
</template>
