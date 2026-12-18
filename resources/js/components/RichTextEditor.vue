<script setup>
import Placeholder from '@tiptap/extension-placeholder';
import StarterKit from '@tiptap/starter-kit';
import { FontSize, TextStyle } from '@tiptap/extension-text-style';
import { EditorContent, useEditor } from '@tiptap/vue-3';
import { computed, onBeforeUnmount, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
    inputName: {
        type: String,
        required: true,
    },
    initialContent: {
        type: String,
        default: '',
    },
    placeholder: {
        type: String,
        default: 'Start writing...',
    },
});

const blockOptions = [
    { label: 'P', value: 'paragraph' },
    { label: 'H1', value: 'h1' },
    { label: 'H2', value: 'h2' },
    { label: 'H3', value: 'h3' },
    { label: 'H4', value: 'h4' },
    { label: 'H5', value: 'h5' },
];

const fontSizes = ['14px', '16px', '18px', '20px', '22px', '24px', '26px', '28px', '30px', '32px'];
const blockMenuOpen = ref(false);
const fontSizeMenuOpen = ref(false);
const root = ref(null);

const editor = useEditor({
    extensions: [
        StarterKit.configure({
            heading: {
                levels: [1, 2, 3, 4, 5],
            },
            link: {
                openOnClick: false,
                autolink: true,
            },
        }),
        TextStyle,
        FontSize,
        Placeholder.configure({
            placeholder: props.placeholder,
            emptyEditorClass: 'is-editor-empty',
        }),
    ],
    content: props.initialContent,
    editorProps: {
        attributes: {
            class: 'experience-editor prose-editor min-h-[280px] px-5 py-4 text-white outline-none',
        },
    },
});

const setLink = () => {
    if (!editor.value) {
        return;
    }

    const previous = editor.value.getAttributes('link').href ?? '';
    const url = window.prompt('Link URL', previous);
    if (url === null) {
        return;
    }

    if (url.trim() === '') {
        editor.value.chain().focus().extendMarkRange('link').unsetLink().run();
        return;
    }

    editor.value.chain().focus().extendMarkRange('link').setLink({ href: url.trim() }).run();
};

const isBlockActive = (value) => {
    if (!editor.value) {
        return false;
    }

    if (value === 'paragraph') {
        return editor.value.isActive('paragraph');
    }

    return editor.value.isActive('heading', { level: Number(value.replace('h', '')) });
};

const applyBlock = (event) => {
    const value = event.target.value;

    if (!editor.value) {
        return;
    }

    const chain = editor.value.chain().focus();

    if (value === 'paragraph') {
        chain.setParagraph().run();
        return;
    }

    chain.toggleHeading({ level: Number(value.replace('h', '')) }).run();
};

const currentBlock = () => {
    if (!editor.value) {
        return 'paragraph';
    }

    for (const level of [1, 2, 3, 4, 5]) {
        if (editor.value.isActive('heading', { level })) {
            return `h${level}`;
        }
    }

    return 'paragraph';
};

const currentBlockLabel = computed(() => {
    return blockOptions.find((option) => option.value === currentBlock())?.label ?? 'P';
});

const applyFontSize = (event) => {
    const value = event.target.value;

    if (!editor.value) {
        return;
    }

    editor.value.chain().focus().setFontSize(value).run();
};

const currentFontSize = () => {
    if (!editor.value) {
        return '16px';
    }

    return editor.value.getAttributes('textStyle').fontSize || '16px';
};

const closeMenus = () => {
    blockMenuOpen.value = false;
    fontSizeMenuOpen.value = false;
};

const selectBlockOption = (value) => {
    applyBlock({ target: { value } });
    blockMenuOpen.value = false;
};

const selectFontSize = (value) => {
    applyFontSize({ target: { value } });
    fontSizeMenuOpen.value = false;
};

const handleOutsideClick = (event) => {
    if (!root.value?.contains(event.target)) {
        closeMenus();
    }
};

onMounted(() => {
    document.addEventListener('click', handleOutsideClick);
});

watch(
    () => props.initialContent,
    (value) => {
        if (!editor.value || editor.value.getHTML() === value) {
            return;
        }

        editor.value.commands.setContent(value || '', false);
    },
);

onBeforeUnmount(() => {
    editor.value?.destroy();
});

onUnmounted(() => {
    document.removeEventListener('click', handleOutsideClick);
});
</script>

<template>
    <div ref="root" class="relative rounded-[20px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] shadow-[inset_0_1px_0_rgba(255,255,255,0.03)]">
        <div class="relative z-20 flex flex-wrap items-center gap-2 border-b border-white/6 px-4 py-3">
            <div class="relative">
                <button
                    type="button"
                    class="flex h-10 min-w-[102px] items-center justify-between rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 outline-none transition hover:bg-white/[0.08] focus:border-[#5d66ff]/60"
                    :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/10 text-white': blockMenuOpen }"
                    @click.stop="blockMenuOpen = !blockMenuOpen; fontSizeMenuOpen = false"
                >
                    <span>{{ currentBlockLabel }}</span>
                    <span class="flex items-center text-white/66">
                        <svg viewBox="0 0 20 20" class="h-4 w-4 transition duration-200" :class="{ 'rotate-180': blockMenuOpen }" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
                <div v-if="blockMenuOpen" class="absolute left-0 top-[calc(100%+10px)] z-30 w-[150px] overflow-hidden rounded-[18px] border border-white/10 bg-[#161d31] p-2 shadow-[0_22px_48px_rgba(4,10,24,0.44)]">
                    <button
                        v-for="option in blockOptions"
                        :key="option.value"
                        type="button"
                        class="flex w-full items-center justify-between rounded-[12px] px-3 py-2.5 text-left text-[13px] font-medium transition"
                        :class="option.value === currentBlock() ? 'bg-[#5d66ff]/18 text-white' : 'text-white/78 hover:bg-white/[0.06] hover:text-white'"
                        @click.stop="selectBlockOption(option.value)"
                    >
                        <span>{{ option.label }}</span>
                        <span v-if="option.value === currentBlock()" class="inline-flex h-2.5 w-2.5 rounded-full bg-[#6a6eff] shadow-[0_0_0_4px_rgba(106,110,255,0.18)]"></span>
                    </button>
                </div>
            </div>

            <div class="relative">
                <button
                    type="button"
                    class="flex h-10 min-w-[116px] items-center justify-between rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 outline-none transition hover:bg-white/[0.08] focus:border-[#5d66ff]/60"
                    :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/10 text-white': fontSizeMenuOpen }"
                    @click.stop="fontSizeMenuOpen = !fontSizeMenuOpen; blockMenuOpen = false"
                >
                    <span>{{ currentFontSize() }}</span>
                    <span class="flex items-center text-white/66">
                        <svg viewBox="0 0 20 20" class="h-4 w-4 transition duration-200" :class="{ 'rotate-180': fontSizeMenuOpen }" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                </button>
                <div v-if="fontSizeMenuOpen" class="absolute left-0 top-[calc(100%+10px)] z-30 w-[150px] overflow-hidden rounded-[18px] border border-white/10 bg-[#161d31] p-2 shadow-[0_22px_48px_rgba(4,10,24,0.44)]">
                    <button
                        v-for="size in fontSizes"
                        :key="size"
                        type="button"
                        class="flex w-full items-center justify-between rounded-[12px] px-3 py-2.5 text-left text-[13px] font-medium transition"
                        :class="size === currentFontSize() ? 'bg-[#5d66ff]/18 text-white' : 'text-white/78 hover:bg-white/[0.06] hover:text-white'"
                        @click.stop="selectFontSize(size)"
                    >
                        <span>{{ size }}</span>
                        <span v-if="size === currentFontSize()" class="inline-flex h-2.5 w-2.5 rounded-full bg-[#6a6eff] shadow-[0_0_0_4px_rgba(106,110,255,0.18)]"></span>
                    </button>
                </div>
            </div>

            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('bold') }" @click="editor?.chain().focus().toggleBold().run()">
                B
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] italic font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('italic') }" @click="editor?.chain().focus().toggleItalic().run()">
                I
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] underline font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('underline') }" @click="editor?.chain().focus().toggleUnderline().run()">
                U
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] line-through font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('strike') }" @click="editor?.chain().focus().toggleStrike().run()">
                S
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('bulletList') }" @click="editor?.chain().focus().toggleBulletList().run()">
                • List
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('orderedList') }" @click="editor?.chain().focus().toggleOrderedList().run()">
                1. List
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('blockquote') }" @click="editor?.chain().focus().toggleBlockquote().run()">
                Quote
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-mono font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('codeBlock') }" @click="editor?.chain().focus().toggleCodeBlock().run()">
                &lt;/&gt;
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" :class="{ 'border-[#5d66ff]/60 bg-[#5d66ff]/18 text-white': editor?.isActive('link') }" @click="setLink">
                Link
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" @click="editor?.chain().focus().setHorizontalRule().run()">
                Divider
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" @click="editor?.chain().focus().undo().run()">
                Undo
            </button>
            <button type="button" class="inline-flex h-10 min-w-10 items-center justify-center rounded-[12px] border border-white/8 bg-white/[0.03] px-3 text-[13px] font-medium text-white/82 transition hover:bg-white/[0.08]" @click="editor?.chain().focus().redo().run()">
                Redo
            </button>
        </div>

        <div class="overflow-hidden rounded-b-[20px]">
            <EditorContent :editor="editor" />
            <input type="hidden" :name="inputName" :value="editor && !editor.isEmpty ? editor.getHTML() : ''">
        </div>
    </div>
</template>
