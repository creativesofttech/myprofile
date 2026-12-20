<script setup>
import AppIcon from './AppIcon.vue';

defineProps({
    profile: {
        type: Object,
        default: () => ({}),
    },
    contacts: {
        type: Array,
        default: () => [],
    },
    socials: {
        type: Array,
        default: () => [],
    },
    navItems: {
        type: Array,
        default: () => [],
    },
    currentPage: {
        type: String,
        default: 'about',
    },
    showMenus: {
        type: Boolean,
        default: false,
    },
});

const emit = defineEmits(['close', 'preview-avatar']);
</script>

<template>
    <div>
        <div class="flex flex-col items-center">
            <div class="flex h-[120px] w-[120px] items-center justify-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)] xl:h-[148px] xl:w-[148px]">
                <button
                    v-if="profile.avatar_url"
                    type="button"
                    :aria-label="`Enlarge ${profile.full_name || 'profile'} photo`"
                    class="group relative block h-[102px] w-[102px] cursor-zoom-in overflow-hidden rounded-full focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8f9eff] xl:h-[126px] xl:w-[126px]"
                    @click="emit('preview-avatar')"
                >
                    <img
                        :src="profile.avatar_url"
                        :alt="profile.full_name || 'Profile avatar'"
                        class="h-full w-full rounded-full object-cover transition-transform duration-200 group-hover:scale-105"
                    >
                </button>
                <div
                    v-else
                    class="flex h-[102px] w-[102px] items-center justify-center rounded-full bg-[#1b2340] text-[48px] font-semibold text-white xl:h-[126px] xl:w-[126px] xl:text-[60px]"
                >
                    {{ profile.initial || 'R' }}
                </div>
            </div>
            <h2 class="mt-6 text-center text-[28px] font-semibold uppercase leading-tight tracking-[-0.03em] xl:mt-7 xl:text-[34px]">
                <span class="text-white">{{ profile.first_name || 'MD' }}</span>
                {{ ' ' }}
                <span class="text-[#6d72ff]">{{ profile.last_name || 'RUKHUMUDDIN' }}</span>
            </h2>
            <p class="mt-2.5 text-[16px] text-white/88 xl:mt-3 xl:text-[18px]">{{ profile.title || 'Full Stack Developer' }}</p>
            <div class="mt-5 h-[3px] w-[48px] rounded-full bg-[#6a6cff] xl:mt-6"></div>
        </div>

        <section v-if="showMenus" class="mt-8">
            <h3 class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/90">Menu</h3>
            <nav class="mt-4 space-y-2">
                <a
                    v-for="item in navItems"
                    :key="item.key"
                    :href="item.href"
                    @click="emit('close')"
                    :class="[
                        'flex items-center gap-3.5 rounded-[14px] px-4 py-3 text-[15px] font-medium transition',
                        currentPage === item.key
                            ? 'bg-[linear-gradient(90deg,#5b46f9_0%,#5a63ff_100%)] text-white shadow-[0_12px_24px_rgba(85,79,255,0.28)]'
                            : 'text-white/82 hover:bg-white/8 hover:text-white',
                    ]"
                >
                    <AppIcon :name="item.icon" class="h-5 w-5 shrink-0" />
                    <span>{{ item.label }}</span>
                </a>
            </nav>

            <a
                v-if="profile.resume_url"
                :href="profile.resume_url"
                target="_blank"
                rel="noopener noreferrer"
                download
                class="mt-4 flex items-center justify-center gap-2 rounded-[14px] border border-white/15 bg-white/5 px-4 py-3 text-[14px] font-medium text-white transition hover:border-[#6d72ff] hover:bg-white/10"
            >
                <AppIcon name="download" class="h-4.5 w-4.5" />
                <span>Download CV</span>
            </a>
        </section>

        <section class="mt-9 xl:mt-10">
            <h3 class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/90">Contact</h3>
            <div class="mt-5 space-y-4 xl:space-y-5">
                <div v-for="item in contacts" :key="item.value" class="flex items-center gap-4 text-[14px] text-white/90 xl:text-[15px]">
                    <AppIcon :name="item.icon" class="h-5 w-5 shrink-0 text-white/90" />
                    <span class="break-all">{{ item.value }}</span>
                </div>
            </div>
            <div class="mt-7 flex items-center gap-4 text-white/90">
                <a
                    v-for="item in socials"
                    :key="item.icon"
                    :href="item.href"
                    :aria-label="item.label || item.icon"
                    :title="item.label || item.icon"
                    :target="item.href !== '#' ? '_blank' : null"
                    :rel="item.href !== '#' ? 'noopener noreferrer' : null"
                    class="flex h-10 w-10 items-center justify-center rounded-full border border-white/10 bg-white/5 transition hover:border-[#6d72ff] hover:text-[#8e92ff]"
                >
                    <AppIcon :name="item.icon" class="h-5 w-5" />
                </a>
            </div>
        </section>
    </div>
</template>
