<script setup>
import { computed } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    totalItems: {
        type: Number,
        default: 0,
    },
    perPage: {
        type: Number,
        default: 6,
    },
    currentPage: {
        type: Number,
        default: 1,
    },
    itemLabel: {
        type: String,
        default: 'items',
    },
    ariaLabel: {
        type: String,
        default: 'Pagination',
    },
});

const emit = defineEmits(['update:currentPage']);

const totalPages = computed(() => Math.max(1, Math.ceil(props.totalItems / Math.max(1, props.perPage))));
const safeCurrentPage = computed(() => Math.min(Math.max(1, props.currentPage), totalPages.value));

const rangeStart = computed(() => (props.totalItems === 0 ? 0 : (safeCurrentPage.value - 1) * props.perPage + 1));
const rangeEnd = computed(() => Math.min(safeCurrentPage.value * props.perPage, props.totalItems));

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

const selectPage = (page) => {
    if (typeof page !== 'number') {
        return;
    }

    const clamped = Math.min(Math.max(1, page), totalPages.value);
    if (clamped !== safeCurrentPage.value) {
        emit('update:currentPage', clamped);
    }
};
</script>

<template>
    <nav
        v-if="totalPages > 1"
        :aria-label="ariaLabel"
        class="mt-8 flex flex-col items-center justify-between gap-4 border-t border-[#eef1f7] pt-6 sm:flex-row"
    >
        <p class="text-[13px] text-[#66738f]">
            Showing <span class="font-semibold text-[#1f2a44]">{{ rangeStart }}–{{ rangeEnd }}</span> of
            <span class="font-semibold text-[#1f2a44]">{{ totalItems }}</span> {{ itemLabel }}
        </p>

        <div class="flex flex-wrap items-center justify-center gap-1.5">
            <button
                type="button"
                :disabled="safeCurrentPage <= 1"
                @click="selectPage(safeCurrentPage - 1)"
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
                    @click="selectPage(item)"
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
                @click="selectPage(safeCurrentPage + 1)"
                class="inline-flex h-9 items-center gap-1.5 rounded-[11px] border border-[#e4e8f3] bg-white px-3 text-[13px] font-medium text-[#4b587c] transition hover:border-[#5f67ff]/50 hover:text-[#5f67ff] disabled:cursor-not-allowed disabled:opacity-45"
            >
                <span>Next</span>
                <AppIcon name="arrow-right" class="h-3.5 w-3.5" />
            </button>
        </div>
    </nav>
</template>
