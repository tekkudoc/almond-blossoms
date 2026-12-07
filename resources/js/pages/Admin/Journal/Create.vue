<script setup>
import { ref } from 'vue';
import { Head, Link, useForm, router } from '@inertiajs/vue3';
import AppLayout from '@/layouts/app/AppSidebarLayout.vue';
import { QuillEditor } from '@vueup/vue-quill';
import '@vueup/vue-quill/dist/vue-quill.snow.css';

import {
    ImagePlus,
    ArrowLeft,
    CheckCircle2,
    Settings2,
    UploadCloud,
    Calendar,
} from 'lucide-vue-next';

defineOptions({ layout: AppLayout });

const currentDate = new Intl.DateTimeFormat('en-US', {
    month: 'long',
    day: 'numeric',
    year: 'numeric',
}).format(new Date());

const form = useForm({
    title: '',
    slug: '',
    content: '',
    excerpt: '',
    category: 'Advice & Planning',
    status: 'draft',
    featured_image: null,
    seo_title: '',
    seo_description: '',
});

const submit = () => {
    // A standard POST request is perfect.
    form.post('/admin/posts', {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            console.log('Post created successfully!');
        },
    });
};

const toggleStatus = () => {
    form.status = form.status === 'draft' ? 'published' : 'draft';
};

const imagePreview = ref(null);
const handleImageUpload = (e) => {
    const file = e.target.files[0];
    if (file) {
        form.featured_image = file;
        imagePreview.value = URL.createObjectURL(file);
    }
};
</script>

<template>
    <Head title="Write a Story | Almond-Blossoms" />

    <div class="mx-auto w-full max-w-[100rem] p-6 md:p-10 lg:p-12">
        <!-- Back Button (Top Left) -->
        <div class="mb-8">
            <Link
                href="/admin/posts"
                class="flex w-max items-center gap-2 text-[0.65rem] font-bold tracking-widest text-brand-wine/60 uppercase transition-colors hover:text-brand-wine"
            >
                <ArrowLeft class="h-4 w-4" /> Back to Journal
            </Link>
        </div>

        <!-- TWO COLUMN LAYOUT -->
        <form
            @submit.prevent="submit"
            class="flex flex-col items-start gap-8 lg:flex-row lg:gap-12"
        >
            <!-- ========================================== -->
            <!-- LEFT: THE MANUSCRIPT CANVAS                -->
            <!-- ========================================== -->
            <div class="flex w-full flex-col gap-12 lg:w-2/3 xl:w-3/4">
                <!-- The Writing Canvas -->
                <div
                    class="overflow-hidden rounded-lg border border-brand-rose/10 bg-white shadow-[0_20px_60px_-15px_rgba(90,24,44,0.08)]"
                >
                    <!-- Cover Image -->
                    <label
                        class="group relative flex aspect-[21/9] w-full cursor-pointer flex-col items-center justify-center overflow-hidden border-b border-brand-rose/10 bg-brand-light/20"
                    >
                        <img
                            v-if="imagePreview"
                            :src="imagePreview"
                            class="absolute inset-0 h-full w-full object-cover opacity-90 transition-opacity group-hover:opacity-70"
                        />
                        <div
                            class="relative z-10 rounded-md bg-white/40 p-6 text-center opacity-0 backdrop-blur-md transition-all group-hover:opacity-100"
                            :class="{
                                '!border-none !bg-transparent !opacity-100 !shadow-none':
                                    !imagePreview,
                            }"
                        >
                            <UploadCloud
                                class="mx-auto mb-2 h-10 w-10 text-brand-wine/60"
                            />
                            <span
                                class="text-[0.65rem] font-bold tracking-widest text-brand-wine uppercase"
                            >
                                {{
                                    imagePreview
                                        ? 'Change Cover Image'
                                        : 'Upload Cover Image'
                                }}
                            </span>
                            <p
                                class="mt-2 hidden text-xs font-light text-brand-wine/50 sm:block"
                            >
                                High resolution landscape image recommended
                            </p>
                        </div>
                        <input
                            type="file"
                            @change="handleImageUpload"
                            class="hidden"
                            accept="image/*"
                        />
                    </label>

                    <!-- Editor Area -->
                    <div class="flex flex-col items-center p-8 sm:p-16">
                        <!-- Meta Data Display -->
                        <div
                            class="mb-8 flex items-center justify-center gap-6 text-brand-wine/40"
                        >
                            <div class="flex items-center gap-2">
                                <Calendar class="h-3.5 w-3.5" />
                                <span
                                    class="text-[0.65rem] font-semibold tracking-widest uppercase"
                                    >{{ currentDate }}</span
                                >
                            </div>
                            <div
                                class="h-1 w-1 rounded-full bg-brand-rose/50"
                            ></div>
                            <div class="flex items-center gap-2">
                                <img
                                    src="/images/about/judith-avatar.jpg"
                                    alt=""
                                    class="h-5 w-5 rounded-full object-cover"
                                />
                                <span
                                    class="text-[0.65rem] font-semibold tracking-widest uppercase"
                                    >Judith</span
                                >
                            </div>
                        </div>

                        <!-- Title Input -->
                        <input
                            v-model="form.title"
                            type="text"
                            class="mb-12 w-full border-none text-center font-serif text-4xl leading-tight text-brand-wine outline-none placeholder:text-brand-wine/20 placeholder:italic focus:ring-0 md:text-5xl lg:text-6xl"
                            placeholder="Write a breathtaking title..."
                        />
                        <p
                            v-if="form.errors.title"
                            class="-mt-8 mb-4 text-center text-xs text-red-500"
                        >
                            {{ form.errors.title }}
                        </p>

                        <!-- The Rich Text Editor -->
                        <div class="editor-wrapper w-full">
                            <QuillEditor
                                v-model:content="form.content"
                                contentType="html"
                                theme="snow"
                                toolbar="essential"
                                placeholder="Once upon a time..."
                            />
                        </div>
                        <p
                            v-if="form.errors.content"
                            class="mt-4 text-center text-xs text-red-500"
                        >
                            {{ form.errors.content }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- ========================================== -->
            <!-- RIGHT: THE STICKY PUBLISHING SIDEBAR       -->
            <!-- ========================================== -->
            <div class="w-full lg:w-1/3 xl:w-1/4">
                <!-- Sticky container -->
                <div class="sticky top-24 flex flex-col gap-6 pb-12">
                    <!-- Primary Publish Card -->
                    <div
                        class="rounded-lg border border-brand-rose/30 bg-brand-blush/80 p-6 shadow-2xl backdrop-blur-xl"
                    >
                        <h3
                            class="mb-6 border-b border-brand-rose/20 pb-3 text-[0.65rem] font-bold tracking-[0.2em] text-brand-wine uppercase"
                        >
                            Publishing
                        </h3>

                        <!-- Big Save Button -->
                        <button
                            type="submit"
                            :disabled="form.processing"
                            class="mb-8 flex w-full items-center justify-center gap-2 rounded-sm bg-brand-wine px-6 py-4 text-[0.65rem] font-bold tracking-[0.2em] text-brand-light uppercase shadow-md transition-all hover:bg-brand-rose disabled:opacity-50"
                        >
                            <CheckCircle2 class="h-4 w-4" />
                            {{
                                form.processing ? 'Saving...' : 'Publish Story'
                            }}
                        </button>

                        <!-- Status Toggle -->
                        <div class="mb-6 flex items-center justify-between">
                            <span class="font-serif text-xl text-brand-wine"
                                >Status</span
                            >
                            <button
                                type="button"
                                @click="toggleStatus"
                                class="group flex items-center gap-3 focus:outline-none"
                            >
                                <span
                                    class="text-[0.65rem] font-semibold tracking-widest uppercase"
                                    :class="
                                        form.status === 'published'
                                            ? 'text-brand-wine'
                                            : 'text-brand-wine/40'
                                    "
                                    >{{ form.status }}</span
                                >
                                <div
                                    class="relative h-5 w-10 rounded-full transition-colors"
                                    :class="
                                        form.status === 'published'
                                            ? 'bg-brand-wine'
                                            : 'bg-brand-rose/30'
                                    "
                                >
                                    <div
                                        class="absolute top-0.5 left-0.5 h-4 w-4 rounded-full bg-white transition-transform"
                                        :class="
                                            form.status === 'published'
                                                ? 'translate-x-5'
                                                : 'translate-x-0'
                                        "
                                    ></div>
                                </div>
                            </button>
                        </div>

                        <!-- Category Select -->
                        <div class="flex flex-col gap-2">
                            <span class="font-serif text-xl text-brand-wine"
                                >Category</span
                            >
                            <select
                                v-model="form.category"
                                class="w-full cursor-pointer rounded-sm border border-brand-rose/30 bg-white p-3 text-sm font-light text-brand-wine/80 shadow-inner transition-all outline-none focus:border-brand-wine focus:ring-1 focus:ring-brand-wine"
                            >
                                <option value="Advice & Planning">
                                    Advice & Planning
                                </option>
                                <option value="Photography">Photography</option>
                                <option value="Styling & Design">
                                    Styling & Design
                                </option>
                                <option value="Real Weddings">
                                    Real Weddings
                                </option>
                            </select>
                            <p
                                v-if="form.errors.category"
                                class="mt-1 text-xs text-red-500"
                            >
                                {{ form.errors.category }}
                            </p>
                        </div>
                    </div>

                    <!-- Excerpt Card -->
                    <div
                        class="rounded-lg border border-brand-rose/20 bg-white p-6 shadow-lg"
                    >
                        <h3
                            class="mb-4 border-b border-brand-rose/20 pb-3 text-[0.65rem] font-bold tracking-[0.2em] text-brand-wine uppercase"
                        >
                            Story Excerpt
                        </h3>
                        <p class="mb-4 text-xs font-light text-brand-wine/50">
                            A brief, captivating summary for the journal index.
                        </p>
                        <textarea
                            v-model="form.excerpt"
                            rows="5"
                            class="w-full resize-none rounded-sm border border-brand-rose/30 bg-brand-blush/30 p-4 text-sm font-light shadow-inner transition-all focus:ring-1 focus:ring-brand-wine focus:outline-none"
                            placeholder="Write a summary..."
                        ></textarea>
                    </div>

                    <!-- SEO Optimization Card -->
                    <div
                        class="rounded-lg border border-brand-rose/20 bg-white p-6 shadow-lg"
                    >
                        <h3
                            class="mb-4 border-b border-brand-rose/20 pb-3 text-[0.65rem] font-bold tracking-[0.2em] text-brand-wine uppercase"
                        >
                            SEO Optimization
                        </h3>
                        <div class="space-y-4">
                            <div>
                                <label
                                    class="mb-2 block text-[0.65rem] font-bold tracking-widest text-brand-wine/80 uppercase"
                                    >Meta Title</label
                                >
                                <input
                                    v-model="form.seo_title"
                                    type="text"
                                    class="w-full rounded-sm border border-brand-rose/30 bg-brand-blush/30 p-3 text-sm font-light shadow-inner transition-all focus:ring-1 focus:ring-brand-wine focus:outline-none"
                                    placeholder="Optional meta title..."
                                />
                            </div>
                            <div>
                                <label
                                    class="mb-2 block text-[0.65rem] font-bold tracking-widest text-brand-wine/80 uppercase"
                                    >Meta Description</label
                                >
                                <textarea
                                    v-model="form.seo_description"
                                    rows="3"
                                    class="w-full resize-none rounded-sm border border-brand-rose/30 bg-brand-blush/30 p-3 text-sm font-light shadow-inner transition-all focus:ring-1 focus:ring-brand-wine focus:outline-none"
                                    placeholder="Optional meta description..."
                                ></textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</template>

<style>
/* Clean Quill Customization */
.editor-wrapper {
    width: 100%;
    max-width: 100%;
}
.editor-wrapper .ql-container.ql-snow {
    border: none !important;
    background: transparent;
}
.editor-wrapper .ql-toolbar.ql-snow {
    border: none !important;
    border-bottom: 1px solid color-mix(in srgb, var(--color-brand-rose) 40%, transparent) !important;
    background-color: transparent;
    padding: 0 0 16px 0;
    margin-bottom: 32px;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    width: 100%;
}
.editor-wrapper .ql-editor {
    padding: 0;
    min-height: 500px;
    font-family: 'Montserrat', sans-serif;
    font-weight: 300;
    font-size: 1.15rem;
    color: var(--color-brand-dark);
    line-height: 1.9;
}
.editor-wrapper .ql-editor.ql-blank::before {
    color: rgba(162, 118, 129, 0.4);
    font-style: italic;
    left: 0;
    text-align: center;
    width: 100%;
    font-size: 1.5rem;
    font-family: 'Cormorant Garamond', serif;
}
.editor-wrapper .ql-editor h1,
.editor-wrapper .ql-editor h2 {
    font-family: 'Cormorant Garamond', serif;
    color: var(--color-brand-wine);
    font-weight: 400;
    margin-top: 3rem;
    margin-bottom: 1.5rem;
}
.editor-wrapper .ql-editor h1 {
    font-size: 3rem;
    line-height: 1.1;
}
.editor-wrapper .ql-editor h2 {
    font-size: 2.25rem;
    line-height: 1.2;
    border-bottom: 1px solid color-mix(in srgb, var(--color-brand-rose) 20%, transparent);
    padding-bottom: 0.5rem;
}
.editor-wrapper .ql-editor blockquote {
    border-left: none;
    padding: 2rem 3rem;
    font-family: 'Cormorant Garamond', serif;
    font-style: italic;
    font-size: 1.75rem;
    color: var(--color-brand-wine);
    margin: 3rem 0;
    text-align: center;
    position: relative;
    background: color-mix(in srgb, var(--color-brand-light) 25%, transparent);
    border-radius: 4px;
}
.editor-wrapper .ql-editor blockquote::before {
    content: '"';
    position: absolute;
    top: -1rem;
    left: 50%;
    transform: translateX(-50%);
    font-size: 4rem;
    color: color-mix(in srgb, var(--color-brand-rose) 30%, transparent);
    font-family: serif;
    line-height: 1;
}
.editor-wrapper .ql-snow .ql-picker.ql-expanded .ql-picker-label,
.editor-wrapper .ql-snow .ql-picker.ql-expanded .ql-picker-label .ql-stroke,
.editor-wrapper .ql-snow .ql-toolbar button:hover .ql-stroke,
.editor-wrapper .ql-snow .ql-toolbar button.ql-active .ql-stroke {
    stroke: var(--color-brand-wine) !important;
}
.editor-wrapper .ql-snow .ql-toolbar button:hover .ql-fill,
.editor-wrapper .ql-snow .ql-toolbar button.ql-active .ql-fill {
    fill: var(--color-brand-wine) !important;
}
</style>
