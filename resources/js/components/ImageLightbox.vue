<script setup>
import { computed, onBeforeUnmount, watch } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    open: {
        type: Boolean,
        default: false,
    },
    variant: {
        type: String,
        default: 'project',
        validator: (value) => ['project', 'avatar'].includes(value),
    },
    src: {
        type: String,
        default: '',
    },
    alt: {
        type: String,
        default: '',
    },
    title: {
        type: String,
        default: '',
    },
    subtitle: {
        type: String,
        default: '',
    },
    category: {
        type: String,
        default: '',
    },
    link: {
        type: String,
        default: '',
    },
    currentIndex: {
        type: Number,
        default: -1,
    },
    totalCount: {
        type: Number,
        default: 0,
    },
});

const emit = defineEmits(['close', 'prev', 'next']);

const hasNavigation = computed(() => props.variant === 'project' && props.totalCount > 1 && props.currentIndex >= 0);

const onKeyDown = (event) => {
    if (!props.open) {
        return;
    }

    if (event.key === 'Escape') {
        event.preventDefault();
        emit('close');
    } else if (event.key === 'ArrowLeft' && hasNavigation.value) {
        event.preventDefault();
        emit('prev');
    } else if (event.key === 'ArrowRight' && hasNavigation.value) {
        event.preventDefault();
        emit('next');
    }
};

let previousOverflow = '';

watch(
    () => props.open,
    (isOpen) => {
        if (typeof document === 'undefined' || typeof window === 'undefined') {
            return;
        }

        if (isOpen) {
            previousOverflow = document.body.style.overflow;
            document.body.style.overflow = 'hidden';
            window.addEventListener('keydown', onKeyDown);
        } else {
            document.body.style.overflow = previousOverflow;
            window.removeEventListener('keydown', onKeyDown);
        }
    },
    { immediate: true },
);

onBeforeUnmount(() => {
    if (typeof document !== 'undefined') {
        document.body.style.overflow = previousOverflow;
    }
    if (typeof window !== 'undefined') {
        window.removeEventListener('keydown', onKeyDown);
    }
});
</script>

<template>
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
                v-if="open && src"
                role="dialog"
                aria-modal="true"
                :aria-label="title || alt || 'Image preview'"
                class="fixed inset-0 z-50 flex items-center justify-center bg-[#0b1224]/85 p-3 backdrop-blur-sm sm:p-6"
                @click.self="emit('close')"
            >
                <div
                    v-if="variant === 'avatar'"
                    class="relative flex w-full max-w-[460px] flex-col items-center rounded-[24px] border border-white/15 bg-[#121b33] p-5 text-white shadow-[0_24px_70px_rgba(0,0,0,0.55)] sm:p-7"
                >
                    <button
                        type="button"
                        aria-label="Close image preview"
                        class="absolute top-3.5 right-3.5 flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20"
                        @click="emit('close')"
                    >
                        <AppIcon name="close" class="h-4 w-4" />
                    </button>

                    <div class="mt-2 flex h-[280px] w-[280px] items-center justify-center overflow-hidden rounded-full bg-[radial-gradient(circle_at_30%_30%,#5568eb_0%,#3c4ca6_60%,#27335e_100%)] p-2 shadow-[0_18px_45px_rgba(12,18,36,0.5)] sm:h-[340px] sm:w-[340px]">
                        <img
                            :src="src"
                            :alt="alt || title || 'Profile avatar'"
                            class="h-full w-full rounded-full object-cover"
                        >
                    </div>

                    <div v-if="title || subtitle" class="mt-4 text-center">
                        <p v-if="title" class="text-[18px] font-bold tracking-[-0.01em] text-white">
                            {{ title }}
                        </p>
                        <p v-if="subtitle" class="mt-0.5 text-[13px] font-medium text-[#b8c4ea]">
                            {{ subtitle }}
                        </p>
                    </div>
                </div>

                <div
                    v-else
                    class="relative flex max-h-[92vh] w-full max-w-[1040px] flex-col overflow-hidden rounded-[20px] border border-white/15 bg-[#0f172a] text-white shadow-[0_28px_80px_rgba(0,0,0,0.6)]"
                >
                    <div class="flex items-center justify-between gap-3 border-b border-white/10 bg-[#141f38] px-4 py-3 sm:px-6">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 v-if="title" class="truncate text-[16px] font-bold tracking-[-0.01em] text-white sm:text-[18px]">
                                    {{ title }}
                                </h3>
                                <span
                                    v-if="category"
                                    class="shrink-0 rounded-full border border-indigo-400/30 bg-indigo-500/20 px-2.5 py-0.5 text-[11px] font-semibold text-indigo-200"
                                >
                                    {{ category }}
                                </span>
                                <span
                                    v-if="hasNavigation"
                                    class="shrink-0 rounded-full bg-white/10 px-2 py-0.5 text-[11px] font-semibold text-slate-300"
                                >
                                    {{ currentIndex + 1 }} / {{ totalCount }}
                                </span>
                            </div>
                            <p v-if="subtitle" class="mt-0.5 truncate text-[12px] text-slate-300 sm:text-[13px]">
                                {{ subtitle }}
                            </p>
                        </div>

                        <div class="flex shrink-0 items-center gap-2">
                            <a
                                v-if="link"
                                :href="link"
                                target="_blank"
                                rel="noreferrer noopener"
                                class="inline-flex h-9 items-center gap-1.5 rounded-[10px] border border-white/15 bg-white/10 px-3 text-[12px] font-semibold text-white transition hover:bg-white/20"
                            >
                                <span>Visit Site</span>
                                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6" />
                                    <polyline points="15 3 21 3 21 9" />
                                    <line x1="10" y1="14" x2="21" y2="3" />
                                </svg>
                            </a>

                            <button
                                type="button"
                                aria-label="Close image preview"
                                class="flex h-9 w-9 items-center justify-center rounded-full border border-white/15 bg-white/10 text-white transition hover:bg-white/20"
                                @click="emit('close')"
                            >
                                <AppIcon name="close" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="relative flex-1 overflow-y-auto bg-[#0b1222] p-3 sm:p-5">
                        <img
                            :src="src"
                            :alt="alt || title || 'Project preview'"
                            class="mx-auto block h-auto w-full rounded-[12px] shadow-[0_12px_34px_rgba(0,0,0,0.45)]"
                        >
                    </div>

                    <div
                        v-if="hasNavigation"
                        class="flex items-center justify-between border-t border-white/10 bg-[#141f38] px-4 py-2.5 sm:px-6"
                    >
                        <button
                            type="button"
                            class="inline-flex h-9 items-center gap-1.5 rounded-[10px] border border-white/15 bg-white/10 px-3 text-[12px] font-semibold text-white transition hover:bg-white/20"
                            @click="emit('prev')"
                        >
                            <AppIcon name="arrow-left" class="h-3.5 w-3.5" />
                            <span>Previous</span>
                        </button>
                        <span class="hidden text-[12px] text-slate-400 sm:inline">Scroll image to inspect full page</span>
                        <button
                            type="button"
                            class="inline-flex h-9 items-center gap-1.5 rounded-[10px] border border-white/15 bg-white/10 px-3 text-[12px] font-semibold text-white transition hover:bg-white/20"
                            @click="emit('next')"
                        >
                            <span>Next</span>
                            <AppIcon name="arrow-right" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
