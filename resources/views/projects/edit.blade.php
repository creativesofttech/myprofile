<x-layouts.admin title="Edit Project" subtitle="Update an existing portfolio project entry" current="projects" mobileCurrent="projects" :user="$user">
    @php
        $inputClass = 'h-[58px] w-full rounded-[18px] border border-white/8 bg-[linear-gradient(180deg,rgba(255,255,255,0.05)_0%,rgba(255,255,255,0.025)_100%)] px-4 text-[15px] text-white shadow-[inset_0_1px_0_rgba(255,255,255,0.03)] outline-none transition placeholder:text-white/28 focus:border-[#5d66ff] focus:bg-white/[0.05]';
        $featuredUrl = $project->featured_image_path ? asset('storage/' . $project->featured_image_path) : null;
        $clientLogoUrl = $project->client_logo_path ? asset('storage/' . $project->client_logo_path) : null;
    @endphp

    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-4 border-b border-white/6 px-5 py-6 sm:px-7 sm:py-7">
                <div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.projects.index') }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white transition hover:bg-white/[0.08]">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <h2 class="text-[26px] font-semibold text-white">Edit Project</h2>
                    </div>
                    <p class="mt-2 text-[15px] text-white/58">Update project information, visuals, and technology details.</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.projects.update', $project) }}" enctype="multipart/form-data" class="p-5 pb-8 pt-7 sm:p-7 sm:pb-10 sm:pt-8">
                @csrf
                @method('PUT')

                <div class="grid gap-6 xl:grid-cols-[340px_minmax(0,1fr)]">
                    <aside class="space-y-6">
                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                            <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Preview</p>
                            <div class="mt-5 overflow-hidden rounded-[22px] border border-white/8 bg-[#121a31] p-4">
                                <div class="aspect-[16/10] rounded-[18px] bg-[linear-gradient(135deg,#182243_0%,#0f1528_100%)] p-5">
                                    <img id="featured-preview-image" src="{{ $featuredUrl ?? '' }}" alt="Featured preview" class="{{ $featuredUrl ? '' : 'hidden' }} h-full w-full object-cover">
                                    <div id="featured-preview-fallback" class="{{ $featuredUrl ? 'hidden' : '' }} flex h-full items-start justify-center pt-3 text-center text-[18px] font-medium text-white/34">Featured Image Preview</div>
                                </div>
                                <div class="space-y-3 px-1 pb-1 pt-4">
                                    <div class="flex items-center gap-3">
                                        <img id="client-logo-preview-image" src="{{ $clientLogoUrl ?? '' }}" alt="Client logo preview" class="{{ $clientLogoUrl ? '' : 'hidden' }} h-10 w-10 rounded-full border border-white/8 bg-[#121a31] p-1 object-contain">
                                        <div id="client-logo-preview-fallback" class="{{ $clientLogoUrl ? 'hidden' : '' }} flex h-10 w-10 items-center justify-center rounded-full border border-white/8 bg-[#121a31] text-[12px] font-semibold uppercase text-white/36">Logo</div>
                                        <div class="min-w-0">
                                            <p id="project-title-preview" class="truncate text-[18px] font-semibold text-white/90">{{ old('project_title', $project->project_title) }}</p>
                                            <p id="project-client-preview" class="truncate text-[13px] text-white/50">{{ old('client', $project->client) }}</p>
                                        </div>
                                    </div>
                                    <div id="tech-stack-preview" class="flex flex-wrap gap-2"></div>
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5">
                            <div class="flex items-center justify-between gap-4">
                                <div>
                                    <h3 class="text-[18px] font-semibold text-white">Visibility</h3>
                                    <p class="mt-2 text-[14px] leading-[1.6] text-white/55">Control whether this project is shown as active in the admin area.</p>
                                </div>
                                <label for="is_active_toggle" class="inline-flex cursor-pointer items-center gap-4">
                                    <input type="hidden" name="is_active" value="0">
                                    <input id="is_active_toggle" type="checkbox" name="is_active" value="1" class="sr-only" {{ old('is_active', $project->is_active) ? 'checked' : '' }}>
                                    <span id="is-active-toggle-track" class="relative inline-flex h-[34px] w-[72px] shrink-0 rounded-full border border-white/10 bg-[#3a4053] transition duration-200">
                                        <span id="is-active-toggle-knob" class="absolute left-[4px] top-1/2 h-[26px] w-[26px] -translate-y-1/2 rounded-full bg-white shadow-[0_8px_18px_rgba(0,0,0,0.22)] transition-all duration-200"></span>
                                    </span>
                                    <span class="min-w-[28px] text-[11px] font-semibold uppercase tracking-[0.16em] text-white/82" id="is-active-toggle-label">
                                        {{ old('is_active', $project->is_active) ? 'ON' : 'OFF' }}
                                    </span>
                                </label>
                            </div>
                        </div>
                    </aside>

                    <div class="space-y-6">
                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Project Info</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="project_title" class="mb-2 block text-[14px] font-medium text-white/82">Project Title</label>
                                    <input id="project_title" name="project_title" type="text" value="{{ old('project_title', $project->project_title) }}" class="{{ $inputClass }}" />
                                    @error('project_title')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="client" class="mb-2 block text-[14px] font-medium text-white/82">Client</label>
                                    <input id="client" name="client" type="text" value="{{ old('client', $project->client) }}" class="{{ $inputClass }}" />
                                    @error('client')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label for="url" class="mb-2 block text-[14px] font-medium text-white/82">URL <span class="text-white/35">(Optional)</span></label>
                                    <input id="url" name="url" type="url" value="{{ old('url', $project->url) }}" class="{{ $inputClass }}" />
                                    @error('url')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                            <div class="mb-5">
                                <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Media</p>
                            </div>
                            <div class="grid gap-5 md:grid-cols-2">
                                <div>
                                    <label for="client_logo" class="mb-2 block text-[14px] font-medium text-white/82">Client Logo <span class="text-white/35">(Optional)</span></label>
                                    <input id="client_logo" name="client_logo" type="file" accept=".jpg,.jpeg,.png,.webp,.svg,image/jpeg,image/png,image/webp,image/svg+xml" class="block w-full rounded-[18px] border border-white/8 bg-white/[0.03] px-4 py-3 text-[14px] text-white file:mr-4 file:rounded-full file:border-0 file:bg-[#5c54ff] file:px-4 file:py-2 file:text-[13px] file:font-medium file:text-white" />
                                    @error('client_logo')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label for="featured_image" class="mb-2 block text-[14px] font-medium text-white/82">Featured Image <span class="text-white/35">(Optional)</span></label>
                                    <input id="featured_image" name="featured_image" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" class="block w-full rounded-[18px] border border-white/8 bg-white/[0.03] px-4 py-3 text-[14px] text-white file:mr-4 file:rounded-full file:border-0 file:bg-[#5c54ff] file:px-4 file:py-2 file:text-[13px] file:font-medium file:text-white" />
                                    @error('featured_image')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="rounded-[26px] border border-white/6 bg-white/[0.03] p-5 pb-6 pt-6 sm:p-6 sm:pb-7 sm:pt-7">
                            <div class="mb-5 flex items-center justify-between gap-4">
                                <div>
                                    <p class="text-[12px] font-semibold uppercase tracking-[0.32em] text-white/45">Tech Stack</p>
                                    <p class="mt-2 text-[14px] text-white/55">Add one or more technologies. These will be saved as JSON.</p>
                                </div>
                                <button type="button" id="add-tech-stack" class="inline-flex h-[44px] items-center justify-center rounded-[14px] border border-white/10 bg-white/[0.04] px-4 text-[14px] font-medium text-white transition hover:bg-white/[0.08]">
                                    Add Tech
                                </button>
                            </div>
                            <div id="tech-stack-list" class="space-y-4">
                                @php($techStacks = old('tech_stack', (array) $project->tech_stack))
                                @foreach ($techStacks as $value)
                                    <div class="flex items-center gap-3 tech-stack-row">
                                        <input name="tech_stack[]" type="text" value="{{ $value }}" class="{{ $inputClass }} flex-1">
                                        <button type="button" class="remove-tech-stack inline-flex h-[44px] w-[44px] items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/72 transition hover:bg-white/[0.08]">
                                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            @error('tech_stack')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                            @error('tech_stack.*')<p class="mt-2 text-[13px] text-[#ff8a8a]">{{ $message }}</p>@enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit" class="inline-flex h-[56px] items-center justify-center rounded-[18px] bg-[linear-gradient(90deg,#5a49f8_0%,#5c67ff_100%)] px-8 text-[15px] font-medium text-white shadow-[0_18px_30px_rgba(90,86,255,0.22)] transition hover:brightness-110">
                                Update Project
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </section>
    </div>

    <template id="tech-stack-template">
        <div class="flex items-center gap-3 tech-stack-row">
            <input name="tech_stack[]" type="text" class="{{ $inputClass }} flex-1">
            <button type="button" class="remove-tech-stack inline-flex h-[44px] w-[44px] items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white/72 transition hover:bg-white/[0.08]">
                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M6 12h12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
            </button>
        </div>
    </template>

    <script>
        (() => {
            const projectTitleInput = document.getElementById('project_title');
            const clientInput = document.getElementById('client');
            const featuredInput = document.getElementById('featured_image');
            const clientLogoInput = document.getElementById('client_logo');
            const projectTitlePreview = document.getElementById('project-title-preview');
            const clientPreview = document.getElementById('project-client-preview');
            const featuredPreviewImage = document.getElementById('featured-preview-image');
            const featuredPreviewFallback = document.getElementById('featured-preview-fallback');
            const clientLogoPreviewImage = document.getElementById('client-logo-preview-image');
            const clientLogoPreviewFallback = document.getElementById('client-logo-preview-fallback');
            const techStackList = document.getElementById('tech-stack-list');
            const techStackPreview = document.getElementById('tech-stack-preview');
            const addTechStackButton = document.getElementById('add-tech-stack');
            const techStackTemplate = document.getElementById('tech-stack-template');

            const refreshTextPreview = () => {
                projectTitlePreview.textContent = projectTitleInput.value.trim() || 'Project Title';
                clientPreview.textContent = clientInput.value.trim() || 'Client Name';
            };

            const refreshTechPreview = () => {
                const values = [...techStackList.querySelectorAll('input[name="tech_stack[]"]')]
                    .map((input) => input.value.trim())
                    .filter(Boolean);

                techStackPreview.innerHTML = '';

                if (values.length === 0) {
                    techStackPreview.innerHTML = '<span class="rounded-full border border-white/8 bg-white/[0.04] px-3 py-1.5 text-[12px] text-white/50">Tech stack tags</span>';
                    return;
                }

                values.forEach((value) => {
                    const tag = document.createElement('span');
                    tag.className = 'rounded-full border border-white/8 bg-white/[0.04] px-3 py-1.5 text-[12px] text-white/78';
                    tag.textContent = value;
                    techStackPreview.appendChild(tag);
                });
            };

            const bindRemoveButtons = () => {
                techStackList.querySelectorAll('.remove-tech-stack').forEach((button) => {
                    button.onclick = () => {
                        const rows = techStackList.querySelectorAll('.tech-stack-row');

                        if (rows.length === 1) {
                            rows[0].querySelector('input').value = '';
                        } else {
                            button.closest('.tech-stack-row').remove();
                        }

                        refreshTechPreview();
                    };
                });
            };

            const previewFile = (input, imageElement, fallbackElement) => {
                const [file] = input.files || [];

                if (!file) {
                    if (!imageElement.dataset.initialSrc) {
                        imageElement.src = '';
                        imageElement.classList.add('hidden');
                        fallbackElement.classList.remove('hidden');
                        return;
                    }

                    imageElement.src = imageElement.dataset.initialSrc;
                    imageElement.classList.remove('hidden');
                    fallbackElement.classList.add('hidden');
                    return;
                }

                const objectUrl = URL.createObjectURL(file);
                imageElement.src = objectUrl;
                imageElement.classList.remove('hidden');
                fallbackElement.classList.add('hidden');
            };

            if (featuredPreviewImage && featuredPreviewImage.src) {
                featuredPreviewImage.dataset.initialSrc = featuredPreviewImage.src;
            }

            if (clientLogoPreviewImage && clientLogoPreviewImage.src) {
                clientLogoPreviewImage.dataset.initialSrc = clientLogoPreviewImage.src;
            }

            projectTitleInput?.addEventListener('input', refreshTextPreview);
            clientInput?.addEventListener('input', refreshTextPreview);

            featuredInput?.addEventListener('change', () => previewFile(featuredInput, featuredPreviewImage, featuredPreviewFallback));
            clientLogoInput?.addEventListener('change', () => previewFile(clientLogoInput, clientLogoPreviewImage, clientLogoPreviewFallback));

            techStackList?.addEventListener('input', (event) => {
                if (event.target.matches('input[name="tech_stack[]"]')) {
                    refreshTechPreview();
                }
            });

            addTechStackButton?.addEventListener('click', () => {
                const fragment = techStackTemplate.content.cloneNode(true);
                techStackList.appendChild(fragment);
                bindRemoveButtons();
            });

            const activeToggle = document.getElementById('is_active_toggle');
            const activeToggleLabel = document.getElementById('is-active-toggle-label');
            const activeToggleTrack = document.getElementById('is-active-toggle-track');
            const activeToggleKnob = document.getElementById('is-active-toggle-knob');

            const refreshToggleLabel = () => {
                if (!activeToggle || !activeToggleLabel || !activeToggleTrack || !activeToggleKnob) {
                    return;
                }

                activeToggleLabel.textContent = activeToggle.checked ? 'ON' : 'OFF';
                activeToggleTrack.classList.toggle('bg-[#5b4ef8]', activeToggle.checked);
                activeToggleTrack.classList.toggle('bg-[#3a4053]', !activeToggle.checked);
                activeToggleKnob.classList.toggle('left-[42px]', activeToggle.checked);
                activeToggleKnob.classList.toggle('left-[4px]', !activeToggle.checked);
            };

            activeToggle?.addEventListener('change', refreshToggleLabel);

            bindRemoveButtons();
            refreshTextPreview();
            refreshTechPreview();
            refreshToggleLabel();
        })();
    </script>
</x-layouts.admin>
