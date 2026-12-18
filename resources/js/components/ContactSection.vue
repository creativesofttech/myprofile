<script setup>
import { computed } from 'vue';
import AppIcon from './AppIcon.vue';

const props = defineProps({
    profile: {
        type: Object,
        default: () => ({}),
    },
    socials: {
        type: Array,
        default: () => [],
    },
});

const contactItems = computed(() => {
    const items = [];

    if (props.profile.personal_email) {
        items.push({
            icon: 'mail',
            label: 'Personal Email',
            value: props.profile.personal_email,
            href: `mailto:${props.profile.personal_email}`,
        });
    }

    if (props.profile.professional_email) {
        items.push({
            icon: 'mail',
            label: 'Work Email',
            value: props.profile.professional_email,
            href: `mailto:${props.profile.professional_email}`,
        });
    }

    if (props.profile.phone_number) {
        items.push({
            icon: 'phone',
            label: 'Phone',
            value: props.profile.phone_number,
            href: `tel:${props.profile.phone_number.replace(/\s+/g, '')}`,
        });
    }

    if (props.profile.alternate_number) {
        items.push({
            icon: 'phone',
            label: 'Alternate Phone',
            value: props.profile.alternate_number,
            href: `tel:${props.profile.alternate_number.replace(/\s+/g, '')}`,
        });
    }

    if (props.profile.location) {
        items.push({
            icon: 'pin',
            label: 'Location',
            value: props.profile.location,
            href: null,
        });
    }

    return items;
});
</script>

<template>
    <section class="px-4 pb-8 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <div class="flex items-center gap-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                <AppIcon name="mail" class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Contact</h2>
                <p class="mt-1 text-[14px] text-[#66738f]">Direct channels and social profiles.</p>
            </div>
        </div>

        <div class="mt-8 grid gap-5 md:grid-cols-2">
            <div
                v-for="item in contactItems"
                :key="`${item.label}-${item.value}`"
                class="flex items-start gap-4 rounded-[20px] border border-[#eceef5] bg-white p-6 shadow-[0_8px_24px_rgba(39,52,93,0.05)]"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-[14px] bg-[#f3f2ff] text-[#5f63ff]">
                    <AppIcon :name="item.icon" class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-[12px] font-semibold uppercase tracking-[0.22em] text-[#7a859e]">{{ item.label }}</p>
                    <a
                        v-if="item.href"
                        :href="item.href"
                        class="mt-2 block break-all text-[16px] font-medium text-[#202b46] transition hover:text-[#5d64ff]"
                    >
                        {{ item.value }}
                    </a>
                    <p v-else class="mt-2 text-[16px] font-medium text-[#202b46]">{{ item.value }}</p>
                </div>
            </div>
        </div>

        <div v-if="socials.length > 0" class="mt-8 rounded-[22px] border border-[#eceef5] bg-white p-6 shadow-[0_8px_24px_rgba(39,52,93,0.05)]">
            <h3 class="text-[12px] font-semibold uppercase tracking-[0.28em] text-[#1f2a44]">Social Profiles</h3>
            <div class="mt-5 flex flex-wrap gap-4">
                <a
                    v-for="item in socials"
                    :key="item.icon"
                    :href="item.href"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-3 rounded-[14px] border border-[#e5e9f5] bg-[#fafbff] px-5 py-3 text-[15px] font-medium capitalize text-[#202b46] transition hover:border-[#5d64ff] hover:text-[#5d64ff]"
                >
                    <AppIcon :name="item.icon" class="h-5 w-5" />
                    <span>{{ item.icon }}</span>
                </a>
            </div>
        </div>
    </section>
</template>
