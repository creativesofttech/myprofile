<x-layouts.admin title="Contact Messages" subtitle="Review inquiries submitted from your public contact page" current="messages" mobileCurrent="contact" :user="$user">
    <div class="space-y-6">
        <section class="rounded-[30px] border border-white/6 bg-[linear-gradient(180deg,rgba(21,29,49,0.98)_0%,rgba(15,22,39,0.98)_100%)] shadow-[0_28px_60px_rgba(2,8,22,0.28)]">
            <div class="flex flex-col gap-5 border-b border-white/6 px-5 py-5 sm:px-7 sm:py-6 xl:flex-row xl:items-center xl:justify-between">
                <div>
                    <h2 class="text-[26px] font-semibold text-white">Contact Messages</h2>
                    <p class="mt-2 text-[15px] text-white/58">Messages submitted through the public `/contact` inquiry form.</p>
                </div>
                @if (session('status'))
                    <div class="inline-flex rounded-full border border-[#2b8f52]/40 bg-[#173922] px-4 py-2 text-[14px] text-[#79df99]">
                        {{ session('status') }}
                    </div>
                @endif
            </div>

            <div class="p-5 sm:p-7">
                @if ($messages->isEmpty())
                    <div class="rounded-[26px] border border-dashed border-white/10 bg-white/[0.02] px-6 py-24 text-center sm:px-10 sm:py-28">
                        <h3 class="text-[22px] font-semibold text-white">No messages yet</h3>
                        <p class="mx-auto mt-5 max-w-[480px] text-[15px] leading-[1.7] text-white/55">When visitors submit the contact form on your portfolio, their inquiries will appear here.</p>
                    </div>
                @else
                    <div class="space-y-4">
                        @foreach ($messages as $item)
                            <article class="rounded-[24px] border border-white/6 bg-white/[0.03] p-5 shadow-[0_18px_40px_rgba(3,8,20,0.2)] sm:p-6">
                                <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-3">
                                            <h3 class="text-[19px] font-semibold text-white">{{ $item->subject }}</h3>
                                            <span class="{{ $item->is_read ? 'border-white/10 bg-white/[0.04] text-white/60' : 'border-[#5d66ff]/40 bg-[#232a5c] text-[#a3abff]' }} rounded-full border px-3 py-0.5 text-[12px] font-medium">
                                                {{ $item->is_read ? 'Read' : 'Unread' }}
                                            </span>
                                        </div>
                                        <p class="mt-2 text-[14px] text-white/75">
                                            <span class="font-medium text-white">{{ $item->full_name }}</span>
                                            &bull;
                                            <a href="mailto:{{ $item->email }}" class="text-[#8a93ff] hover:underline">{{ $item->email }}</a>
                                            &bull;
                                            <a href="tel:{{ preg_replace('/\s+/', '', $item->phone) }}" class="text-white/75 hover:text-white">{{ $item->phone }}</a>
                                        </p>
                                    </div>

                                    <div class="flex shrink-0 items-center gap-2">
                                        <span class="text-[13px] text-white/48">{{ $item->created_at?->format('M j, Y g:i A') }}</span>
                                        @if (! $item->is_read)
                                            <form method="POST" action="{{ route('admin.messages.read', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-full border border-[#5d66ff]/40 bg-[#232a5c] px-3.5 py-1.5 text-[12px] font-medium text-[#a3abff] transition hover:bg-[#2d3573]">
                                                    Mark Read
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.messages.destroy', $item) }}" onsubmit="return confirm('Delete this message?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="rounded-full border border-white/10 bg-white/[0.04] px-3.5 py-1.5 text-[12px] font-medium text-white/65 transition hover:border-[#ff8a8a]/40 hover:bg-[#3b2a2a] hover:text-[#ff9a9a]">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>

                                <p class="mt-4 whitespace-pre-line text-[15px] leading-[1.7] text-white/75">{{ $item->message }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>
    </div>
</x-layouts.admin>
