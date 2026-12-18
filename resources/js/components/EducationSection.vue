<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    education: {
        type: Array,
        default: () => [],
    },
});
</script>

<template>
    <section class="px-4 pb-8 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <div class="flex items-center gap-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                <AppIcon name="school" class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Education</h2>
                <p class="mt-1 text-[14px] text-[#66738f]">Academic background and qualifications.</p>
            </div>
        </div>

        <div
            v-if="education.length === 0"
            class="mt-8 rounded-[22px] border border-dashed border-[#dce2f0] bg-[#fafbff] p-8 text-center text-[15px] text-[#66738f]"
        >
            No education entries available yet.
        </div>

        <div
            v-else
            class="relative mt-8 space-y-6 pl-8 before:absolute before:left-[9px] before:top-2 before:h-[calc(100%-24px)] before:w-px before:bg-[#dfe4f0]"
        >
            <article
                v-for="item in education"
                :key="item.id ?? `${item.degree}-${item.period}`"
                class="relative rounded-[20px] border border-[#eff1f7] bg-white p-6 shadow-[0_8px_24px_rgba(39,52,93,0.05)]"
            >
                <span class="absolute -left-[31px] top-7 h-[18px] w-[18px] rounded-full border-[3px] border-[#cdd3ff] bg-[#5f67ff]"></span>

                <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                    <div>
                        <h3 class="text-[21px] font-semibold text-[#202b46]">{{ item.degree }}</h3>
                        <p class="mt-1 text-[16px] font-medium text-[#5963ff]">{{ item.institution }}</p>
                        <p v-if="item.location" class="mt-1 text-[14px] text-[#6b7690]">{{ item.location }}</p>
                    </div>
                    <span class="w-fit rounded-[10px] bg-[#f5f6fa] px-4 py-2 text-[14px] font-medium text-[#5a647b]">
                        {{ item.period }}
                    </span>
                </div>

                <p v-if="item.description" class="mt-4 text-[15px] leading-7 text-[#66738f]">
                    {{ item.description }}
                </p>
            </article>
        </div>
    </section>
</template>
