<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    groups: {
        type: Array,
        default: () => [],
    },
    compact: {
        type: Boolean,
        default: false,
    },
});
</script>

<template>
    <div v-if="groups.length > 0" :class="compact ? 'mt-10 border-t border-[#eef1f6] pt-7' : 'mt-8 border-t border-[#eef1f6] pt-8'">
        <div class="flex items-center gap-4">
            <div :class="compact ? 'h-11 w-11 rounded-[12px]' : 'h-9 w-9 rounded-[10px]'" class="flex items-center justify-center bg-[#f1efff] text-[#6a63ff]">
                <AppIcon name="code" :class="compact ? 'h-5 w-5' : 'h-4.5 w-4.5'" />
            </div>
            <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Technical Expertise</h2>
        </div>

        <div class="mt-6 grid gap-4 sm:grid-cols-2">
            <article
                v-for="group in groups"
                :key="group.key"
                class="rounded-[18px] border border-[#ebeef5] bg-white p-4 shadow-[0_4px_18px_rgba(41,54,97,0.04)]"
            >
                <h3 class="text-[13px] font-semibold uppercase tracking-[0.22em] text-[#5963ff]">
                    {{ group.label }}
                </h3>
                <div class="mt-3 flex flex-wrap gap-2">
                    <span
                        v-for="item in group.items"
                        :key="item.id ?? item.name"
                        class="rounded-[8px] bg-[#f4f1ff] px-3 py-1.5 text-[13px] font-medium text-[#4a42a8]"
                    >
                        {{ item.name }}
                    </span>
                </div>
            </article>
        </div>
    </div>
</template>
