<x-layouts.admin title="Edit Experience" subtitle="Update an existing company experience entry" current="experience" mobileCurrent="experience" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-4 border-b border-white/6 px-5 py-6 sm:px-7 sm:py-7">
                <div>
                    <div class="flex items-center gap-4">
                        <a href="{{ route('admin.experiences.index') }}" class="inline-flex h-12 w-12 items-center justify-center rounded-full border border-white/10 bg-white/[0.04] text-white transition hover:bg-white/[0.08]">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M15 6 9 12l6 6" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </a>
                        <h2 class="text-[26px] font-semibold text-white">Edit Experience</h2>
                    </div>
                    <p class="mt-2 text-[15px] text-white/58">Update role details, timeline, job description, and 1-page resume visibility.</p>
                </div>
            </div>

            @include('experiences._form', [
                'experience' => $experience,
                'months' => $months,
                'action' => route('admin.experiences.update', $experience),
                'method' => 'PUT',
                'submitLabel' => 'Update Experience',
            ])
        </section>
    </div>
</x-layouts.admin>
