<script setup>
import { computed, reactive, ref } from 'vue';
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

const form = reactive({
    full_name: '',
    phone: '',
    email: '',
    subject: '',
    message: '',
});

const errors = ref({});
const isSubmitting = ref(false);
const successMessage = ref('');
const generalError = ref('');

const inputClass =
    'h-[50px] w-full rounded-[14px] border border-[#dce2f0] bg-[#fafbff] px-4 text-[15px] text-[#1f2a44] outline-none transition placeholder:text-[#8c96ae] focus:border-[#5d64ff] focus:bg-white';

const submitContactForm = async () => {
    errors.value = {};
    successMessage.value = '';
    generalError.value = '';
    isSubmitting.value = true;

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        const response = await fetch('/contact', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-TOKEN': csrfToken,
            },
            body: JSON.stringify(form),
        });

        const payload = await response.json().catch(() => ({}));

        if (response.status === 422 && payload.errors) {
            errors.value = payload.errors;
            return;
        }

        if (!response.ok) {
            generalError.value = payload.message || 'Unable to send your message right now. Please try again.';
            return;
        }

        successMessage.value = payload.message || 'Thank you! Your message has been sent.';
        form.full_name = '';
        form.phone = '';
        form.email = '';
        form.subject = '';
        form.message = '';
    } catch {
        generalError.value = 'Network error while sending your message. Please try again.';
    } finally {
        isSubmitting.value = false;
    }
};
</script>

<template>
    <section class="px-4 pb-8 pt-5 sm:px-6 md:px-8 xl:px-8 xl:py-8">
        <div class="flex items-center gap-4">
            <div class="flex h-10 w-10 items-center justify-center rounded-[12px] bg-[#f1efff] text-[#6a63ff]">
                <AppIcon name="mail" class="h-5 w-5" />
            </div>
            <div>
                <h2 class="text-[12px] font-semibold uppercase tracking-[0.34em] text-[#1f2a44]">Contact</h2>
                <p class="mt-1 text-[14px] text-[#66738f]">Direct channels, social profiles, and message inquiry.</p>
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

        <div class="mt-8 rounded-[22px] border border-[#eceef5] bg-white p-6 shadow-[0_8px_24px_rgba(39,52,93,0.05)]">
            <h3 class="text-[12px] font-semibold uppercase tracking-[0.28em] text-[#1f2a44]">Send a Message</h3>
            <p class="mt-1.5 text-[14px] text-[#66738f]">Have a project, role, or collaboration in mind? Fill out the form below.</p>

            <div
                v-if="successMessage"
                class="mt-5 rounded-[14px] border border-[#bfe8cd] bg-[#eefbf3] px-4 py-3 text-[14px] font-medium text-[#1b6e3a]"
            >
                {{ successMessage }}
            </div>

            <div
                v-if="generalError"
                class="mt-5 rounded-[14px] border border-[#f5c2c7] bg-[#fff5f6] px-4 py-3 text-[14px] font-medium text-[#b4232c]"
            >
                {{ generalError }}
            </div>

            <form class="mt-6 space-y-5" @submit.prevent="submitContactForm">
                <div class="grid gap-5 md:grid-cols-2">
                    <div>
                        <label for="contact_full_name" class="mb-2 block text-[14px] font-medium text-[#202b46]">
                            Full Name <span class="text-[#e14957]">*</span>
                        </label>
                        <input
                            id="contact_full_name"
                            v-model="form.full_name"
                            type="text"
                            required
                            placeholder="Your full name"
                            :class="inputClass"
                        >
                        <p v-if="errors.full_name" class="mt-1.5 text-[13px] text-[#d93848]">{{ errors.full_name[0] }}</p>
                    </div>

                    <div>
                        <label for="contact_phone" class="mb-2 block text-[14px] font-medium text-[#202b46]">
                            Phone <span class="text-[#e14957]">*</span>
                        </label>
                        <input
                            id="contact_phone"
                            v-model="form.phone"
                            type="tel"
                            required
                            placeholder="+91 98765 43210"
                            :class="inputClass"
                        >
                        <p v-if="errors.phone" class="mt-1.5 text-[13px] text-[#d93848]">{{ errors.phone[0] }}</p>
                    </div>

                    <div>
                        <label for="contact_email" class="mb-2 block text-[14px] font-medium text-[#202b46]">
                            Email <span class="text-[#e14957]">*</span>
                        </label>
                        <input
                            id="contact_email"
                            v-model="form.email"
                            type="email"
                            required
                            placeholder="you@example.com"
                            :class="inputClass"
                        >
                        <p v-if="errors.email" class="mt-1.5 text-[13px] text-[#d93848]">{{ errors.email[0] }}</p>
                    </div>

                    <div>
                        <label for="contact_subject" class="mb-2 block text-[14px] font-medium text-[#202b46]">
                            Subject <span class="text-[#e14957]">*</span>
                        </label>
                        <input
                            id="contact_subject"
                            v-model="form.subject"
                            type="text"
                            required
                            placeholder="Project inquiry or role"
                            :class="inputClass"
                        >
                        <p v-if="errors.subject" class="mt-1.5 text-[13px] text-[#d93848]">{{ errors.subject[0] }}</p>
                    </div>
                </div>

                <div>
                    <label for="contact_message" class="mb-2 block text-[14px] font-medium text-[#202b46]">
                        Message <span class="text-[#e14957]">*</span>
                    </label>
                    <textarea
                        id="contact_message"
                        v-model="form.message"
                        rows="4"
                        required
                        placeholder="Tell me about your project, timeline, or requirements..."
                        class="w-full rounded-[14px] border border-[#dce2f0] bg-[#fafbff] p-4 text-[15px] text-[#1f2a44] outline-none transition placeholder:text-[#8c96ae] focus:border-[#5d64ff] focus:bg-white"
                    ></textarea>
                    <p v-if="errors.message" class="mt-1.5 text-[13px] text-[#d93848]">{{ errors.message[0] }}</p>
                </div>

                <div class="flex justify-end">
                    <button
                        type="submit"
                        :disabled="isSubmitting"
                        class="inline-flex h-[48px] items-center justify-center rounded-[14px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-7 text-[15px] font-medium text-white shadow-[0_14px_26px_rgba(90,86,255,0.22)] transition hover:brightness-110 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        {{ isSubmitting ? 'Sending...' : 'Send Message' }}
                    </button>
                </div>
            </form>
        </div>
    </section>
</template>
