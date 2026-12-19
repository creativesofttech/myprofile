<x-layouts.app title="MR Admin Login" :seo="['title' => 'Admin Login — MD Rukhumuddin', 'description' => 'Secure administrator sign-in for managing MD Rukhumuddin portfolio, projects, experience, and blog.', 'robots' => 'noindex, nofollow']">
    <div class="min-h-screen bg-[#0a1124] text-[#1c2742]">
        <div class="relative min-h-screen overflow-hidden bg-[radial-gradient(circle_at_top,#f9fafc_0%,#eef2ff_46%,#f5f7ff_100%)] lg:grid lg:grid-cols-[0.95fr_1.05fr]">
            <div class="pointer-events-none absolute left-[-130px] top-[62%] hidden h-[380px] w-[380px] rounded-full border border-[#6b63ff]/20 lg:block"></div>
            <div class="pointer-events-none absolute left-[-90px] top-[62%] hidden h-[300px] w-[300px] rounded-full border border-[#6b63ff]/16 lg:block"></div>
            <div class="pointer-events-none absolute left-[-50px] top-[62%] hidden h-[220px] w-[220px] rounded-full border border-[#6b63ff]/12 lg:block"></div>
            <div class="pointer-events-none absolute right-[-110px] top-[7%] hidden h-[320px] w-[320px] rounded-full border border-[#6b63ff]/10 lg:block"></div>
            <div class="pointer-events-none absolute right-[-80px] top-[7%] hidden h-[260px] w-[260px] rounded-full border border-[#6b63ff]/8 lg:block"></div>
            <div class="pointer-events-none absolute right-[-40px] top-[7%] hidden h-[200px] w-[200px] rounded-full border border-[#6b63ff]/6 lg:block"></div>

            <section class="relative hidden overflow-hidden bg-[radial-gradient(circle_at_58%_52%,rgba(90,92,255,0.22),transparent_22%),linear-gradient(135deg,#091128_0%,#0d1731_48%,#111a35_100%)] px-10 py-10 text-white lg:flex lg:flex-col">
                <div class="pointer-events-none absolute left-9 top-36 grid grid-cols-4 gap-4 opacity-80">
                    @for ($i = 0; $i < 16; $i++)
                        <span class="h-[4px] w-[4px] rounded-full bg-[#5f63ff]"></span>
                    @endfor
                </div>
                <div class="pointer-events-none absolute bottom-12 right-12 grid grid-cols-4 gap-4 opacity-70">
                    @for ($i = 0; $i < 16; $i++)
                        <span class="h-[4px] w-[4px] rounded-full bg-[#5f63ff]"></span>
                    @endfor
                </div>

                <div class="relative z-10 flex items-center gap-4">
                    <img src="/assests/images/mr-logo-light.png" alt="MR logo light" class="h-14 w-auto object-contain">
                    <div class="h-12 w-px bg-white/12"></div>
                    <div>
                        <h1 class="text-[20px] font-semibold leading-none text-white">Mohammed Rukhumuddin</h1>
                        <p class="mt-2 text-[15px] text-[#6c72ff]">Admin Portal</p>
                    </div>
                </div>

                <div class="relative z-10 mt-24 max-w-[460px]">
                    <h2 class="text-[60px] font-semibold leading-[0.98] tracking-[-0.05em] text-white">
                        <span>Welcome </span><span class="text-[#6b63ff]">Back!</span>
                    </h2>
                    <p class="mt-6 text-[22px] leading-[1.65] text-white/72">
                        Sign in to access your admin dashboard and manage everything seamlessly.
                    </p>
                </div>

                <div class="relative z-10 mt-10 flex justify-center">
                    <div class="flex h-[254px] w-[254px] items-center justify-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)] shadow-[0_30px_60px_rgba(39,49,108,0.4)]">
                        <div class="flex h-[216px] w-[216px] items-center justify-center rounded-full bg-[#121b34] text-[86px] font-semibold text-white">R</div>
                    </div>
                </div>

                <div class="relative z-10 mt-auto grid grid-cols-3 gap-8 pt-12">
                    <div class="min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-[#6d72ff] shadow-[0_10px_30px_rgba(18,24,50,0.24)]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M12 22s-7-3.8-7-10V6l7-3 7 3v6c0 6.2-7 10-7 10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                                <path d="m9.5 12 1.7 1.7 3.3-3.7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 whitespace-nowrap text-[18px] font-medium text-white">Secure Access</h3>
                        <p class="mt-3 text-[15px] leading-8 text-white/68">Your data is protected with top-notch security</p>
                    </div>
                    <div class="min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-[#6d72ff] shadow-[0_10px_30px_rgba(18,24,50,0.24)]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M13 2 6 14h5l-1 8 7-12h-5l1-8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 whitespace-nowrap text-[18px] font-medium text-white">Quick & Easy</h3>
                        <p class="mt-3 text-[15px] leading-8 text-white/68">Fast and seamless admin access</p>
                    </div>
                    <div class="min-w-0">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-white/10 text-[#6d72ff] shadow-[0_10px_30px_rgba(18,24,50,0.24)]">
                            <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <path d="M5 19V9m7 10V5m7 14v-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                            </svg>
                        </div>
                        <h3 class="mt-5 whitespace-nowrap text-[18px] font-medium text-white">Powerful Dashboard</h3>
                        <p class="mt-3 text-[15px] leading-8 text-white/68">Everything you need, all in one place</p>
                    </div>
                </div>
            </section>

            <section class="relative flex min-h-screen flex-col overflow-hidden bg-[radial-gradient(circle_at_top,#ffffff_0%,#f8f9ff_46%,#f2f4ff_100%)] px-6 py-8 sm:px-10 sm:py-10 lg:justify-center lg:px-10 xl:px-14">
                <div class="pointer-events-none absolute left-7 top-44 grid grid-cols-4 gap-4 opacity-80 lg:hidden">
                    @for ($i = 0; $i < 16; $i++)
                        <span class="h-[4px] w-[4px] rounded-full bg-[#5f63ff]"></span>
                    @endfor
                </div>
                <div class="pointer-events-none absolute -right-24 top-[24%] h-[260px] w-[260px] rounded-full border border-[#6b63ff]/12 lg:hidden"></div>
                <div class="pointer-events-none absolute -right-10 top-[24%] h-[180px] w-[180px] rounded-full border border-[#6b63ff]/10 lg:hidden"></div>

                <div class="relative z-10 mx-auto flex w-full max-w-[720px] flex-1 flex-col lg:hidden">
                    <div class="flex justify-center">
                        <div class="flex h-[174px] w-[174px] items-center justify-center rounded-full bg-[radial-gradient(circle_at_30%_30%,#4156c8_0%,#33418a_55%,#27335e_100%)] shadow-[0_18px_48px_rgba(34,44,98,0.32)] sm:h-[210px] sm:w-[210px]">
                            <div class="flex h-[148px] w-[148px] items-center justify-center rounded-full bg-[#121b34] text-[72px] font-semibold text-white sm:h-[180px] sm:w-[180px] sm:text-[88px]">R</div>
                        </div>
                    </div>

                    <div class="mt-8 text-center sm:mt-10">
                        <h2 class="text-[38px] font-semibold leading-none tracking-[-0.05em] text-white sm:text-[56px]">
                            <span>Welcome </span><span class="text-[#6b63ff]">Back!</span>
                        </h2>
                        <p class="mx-auto mt-4 max-w-[560px] text-[18px] leading-[1.7] text-white/78 sm:text-[24px]">
                            Sign in to access your admin dashboard
                        </p>
                    </div>

                    <div class="mt-8 rounded-[30px] border border-white/70 bg-white px-6 py-7 shadow-[0_20px_50px_rgba(20,31,68,0.18)] sm:mt-10 sm:px-8 sm:py-9">
                        <div class="flex justify-center">
                            <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#f1efff] text-[#5f63ff]">
                                <svg viewBox="0 0 24 24" class="h-11 w-11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <rect x="5" y="10" width="14" height="10" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="M8 10V8a4 4 0 1 1 8 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                    <circle cx="12" cy="15" r="1.1" fill="currentColor"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mt-6 text-center">
                            <h1 class="text-[30px] font-semibold tracking-[-0.03em] text-[#18233f] sm:text-[42px]">Admin Login</h1>
                            <p class="mt-3 text-[17px] text-[#5d6985] sm:text-[19px]">Enter your credentials to continue</p>
                        </div>

                        <form method="POST" action="{{ route('login.store') }}" class="mt-9 space-y-6 sm:mt-10">
                            @csrf

                            <div>
                                <label for="email" class="mb-3 block text-[15px] font-medium text-[#161f35] sm:text-[17px]">Email Address</label>
                                <div class="flex h-[66px] items-center gap-4 rounded-[16px] border border-[#e2e7f2] bg-white px-5 focus-within:border-[#dfe4ef] focus-within:bg-white">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#6f7890]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M20 21a8 8 0 1 0-16 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" class="h-full w-full border-0 bg-white p-0 text-[16px] text-[#1d2946] outline-none ring-0 focus:bg-white focus:outline-none focus:ring-0 placeholder:text-[#99a1b8] autofill:shadow-[inset_0_0_0px_1000px_white] autofill:[-webkit-text-fill-color:#1d2946]" placeholder="admin@example.com" required autofocus>
                                </div>
                                @error('email')
                                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-3 block text-[15px] font-medium text-[#161f35] sm:text-[17px]">Password</label>
                                <div class="flex h-[66px] items-center gap-4 rounded-[16px] border border-[#e2e7f2] bg-white px-5 focus-within:border-[#dfe4ef] focus-within:bg-white">
                                    <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#6f7890]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <rect x="5" y="10" width="14" height="10" rx="2.3" stroke="currentColor" stroke-width="1.8"/>
                                        <path d="M8.5 10V8a3.5 3.5 0 1 1 7 0v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    </svg>
                                    <input id="password" type="password" name="password" class="h-full w-full border-0 bg-white p-0 text-[16px] text-[#1d2946] outline-none ring-0 focus:bg-white focus:outline-none focus:ring-0 placeholder:text-[#99a1b8] autofill:shadow-[inset_0_0_0px_1000px_white] autofill:[-webkit-text-fill-color:#1d2946]" placeholder="Enter your password" required>
                                    <button
                                        type="button"
                                        data-password-toggle="password"
                                        aria-label="Show password"
                                        aria-pressed="false"
                                        class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full text-[#707896] outline-none transition hover:text-[#1d2946] focus:outline-none"
                                    >
                                        <svg data-eye-off viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M3 3 21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <path d="M10.6 10.7A2 2 0 0 0 13.4 13.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                            <path d="M9.36 5.37A10.94 10.94 0 0 1 12 5c5.3 0 9.27 3.11 10.5 7-.53 1.16-1.32 2.26-2.32 3.2M6.23 6.23C4.2 7.47 2.69 9.12 1.5 12c.93 2.02 2.4 3.77 4.23 5.02A10.76 10.76 0 0 0 12 19c1.84 0 3.57-.43 5.07-1.18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                        <svg data-eye-on viewBox="0 0 24 24" class="hidden h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                            <path d="M1.5 12C2.73 8.11 6.7 5 12 5s9.27 3.11 10.5 7c-1.23 3.89-5.2 7-10.5 7S2.73 15.89 1.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-4">
                                <label class="inline-flex items-center gap-3 text-[15px] text-[#1d2945]">
                                    <input type="checkbox" name="remember" class="checkbox h-6 w-6 rounded-[7px] border-[#5f63ff] bg-white text-[#5f63ff] [--chkbg:white] [--chkfg:#5f63ff]">
                                    <span>Remember me</span>
                                </label>
                                <a href="#" class="text-[15px] font-medium text-[#4f54ff]">Forgot Password?</a>
                            </div>

                            <button type="submit" class="btn h-[62px] w-full rounded-[16px] border-0 bg-[linear-gradient(90deg,#5639f5_0%,#4d6dff_100%)] text-[18px] font-medium text-white shadow-none hover:opacity-95">
                                Login
                            </button>
                        </form>
                    </div>

                    <div class="mt-auto flex items-center justify-center gap-4 pb-2 pt-10 text-[15px] text-white/72 sm:text-[16px]">
                        <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#6b63ff]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M12 22s-7-3.8-7-10V6l7-3 7 3v6c0 6.2-7 10-7 10Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        </svg>
                        <span>&copy; 2026 Mohammed Rukhumuddin. All rights reserved.</span>
                    </div>
                </div>

                <div class="relative z-10 mx-auto hidden w-full max-w-[620px] rounded-[34px] border border-white/75 bg-white px-12 py-12 shadow-[0_24px_60px_rgba(24,37,80,0.12)] lg:block xl:max-w-[640px] xl:px-14 xl:py-14">
                    <div class="flex justify-center">
                        <div class="flex h-24 w-24 items-center justify-center rounded-full bg-[#f1efff] text-[#5f63ff]">
                            <svg viewBox="0 0 24 24" class="h-11 w-11" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                <rect x="5" y="10" width="14" height="10" rx="2.5" stroke="currentColor" stroke-width="1.7"/>
                                <path d="M8 10V8a4 4 0 1 1 8 0v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                <circle cx="12" cy="15" r="1.1" fill="currentColor"/>
                            </svg>
                        </div>
                    </div>
                    <div class="mt-8 text-center">
                        <h1 class="text-[34px] font-semibold tracking-[-0.04em] text-[#18233f]">Admin Login</h1>
                        <p class="mt-3 text-[18px] text-[#69748e]">Enter your credentials to continue</p>
                    </div>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-12 space-y-8">
                        @csrf

                        <div>
                            <label for="desktop-email" class="mb-3 block text-[15px] font-medium text-[#161f35]">Email Address</label>
                            <div class="flex h-[62px] items-center gap-4 rounded-[14px] border border-[#e2e7f2] bg-white px-5 focus-within:border-[#dfe4ef] focus-within:bg-white">
                                <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#6f7890]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M20 21a8 8 0 1 0-16 0" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                    <circle cx="12" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/>
                                </svg>
                                <input id="desktop-email" type="email" name="email" value="{{ old('email') }}" class="h-full w-full border-0 bg-white p-0 text-[17px] text-[#1d2946] outline-none ring-0 focus:bg-white focus:outline-none focus:ring-0 placeholder:text-[#99a1b8] autofill:shadow-[inset_0_0_0px_1000px_white] autofill:[-webkit-text-fill-color:#1d2946]" placeholder="admin@example.com" required>
                            </div>
                            @error('email')
                                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="desktop-password" class="mb-3 block text-[15px] font-medium text-[#161f35]">Password</label>
                            <div class="flex h-[62px] items-center gap-4 rounded-[14px] border border-[#e2e7f2] bg-white px-5 focus-within:border-[#dfe4ef] focus-within:bg-white">
                                <svg viewBox="0 0 24 24" class="h-6 w-6 text-[#6f7890]" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <rect x="5" y="10" width="14" height="10" rx="2.3" stroke="currentColor" stroke-width="1.8"/>
                                    <path d="M8.5 10V8a3.5 3.5 0 1 1 7 0v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                </svg>
                                <input id="desktop-password" type="password" name="password" class="h-full w-full border-0 bg-white p-0 text-[17px] text-[#1d2946] outline-none ring-0 focus:bg-white focus:outline-none focus:ring-0 placeholder:text-[#99a1b8] autofill:shadow-[inset_0_0_0px_1000px_white] autofill:[-webkit-text-fill-color:#1d2946]" placeholder="Enter your password" required>
                                <button
                                    type="button"
                                    data-password-toggle="desktop-password"
                                    aria-label="Show password"
                                    aria-pressed="false"
                                    class="inline-flex h-9 w-9 flex-none items-center justify-center rounded-full text-[#707896] outline-none transition hover:text-[#1d2946] focus:outline-none"
                                >
                                    <svg data-eye-off viewBox="0 0 24 24" class="h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M3 3 21 21" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <path d="M10.6 10.7A2 2 0 0 0 13.4 13.5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                                        <path d="M9.36 5.37A10.94 10.94 0 0 1 12 5c5.3 0 9.27 3.11 10.5 7-.53 1.16-1.32 2.26-2.32 3.2M6.23 6.23C4.2 7.47 2.69 9.12 1.5 12c.93 2.02 2.4 3.77 4.23 5.02A10.76 10.76 0 0 0 12 19c1.84 0 3.57-.43 5.07-1.18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                    <svg data-eye-on viewBox="0 0 24 24" class="hidden h-6 w-6" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                        <path d="M1.5 12C2.73 8.11 6.7 5 12 5s9.27 3.11 10.5 7c-1.23 3.89-5.2 7-10.5 7S2.73 15.89 1.5 12Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.8"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <label class="inline-flex items-center gap-3 text-[15px] text-[#1d2945]">
                                <input type="checkbox" name="remember" class="checkbox h-5 w-5 rounded-[6px] border-[#5f63ff] bg-white text-[#5f63ff] [--chkbg:white] [--chkfg:#5f63ff]">
                                <span>Remember me</span>
                            </label>
                            <a href="#" class="text-[15px] font-medium text-[#4f54ff]">Forgot Password?</a>
                        </div>

                        <button type="submit" class="btn h-[60px] w-full rounded-[14px] border-0 bg-[linear-gradient(90deg,#5639f5_0%,#4d6dff_100%)] text-[18px] font-medium text-white shadow-none hover:opacity-95">
                            Login
                        </button>
                    </form>
                </div>
            </section>
        </div>
    </div>

    <script>
        (() => {
            document.querySelectorAll('[data-password-toggle]').forEach((button) => {
                button.addEventListener('click', () => {
                    const input = document.getElementById(button.dataset.passwordToggle);
                    if (!input) return;

                    const isHidden = input.type === 'password';
                    input.type = isHidden ? 'text' : 'password';
                    button.setAttribute('aria-pressed', isHidden ? 'true' : 'false');
                    button.setAttribute('aria-label', isHidden ? 'Hide password' : 'Show password');
                    button.querySelector('[data-eye-off]')?.classList.toggle('hidden', isHidden);
                    button.querySelector('[data-eye-on]')?.classList.toggle('hidden', !isHidden);
                });
            });
        })();
    </script>
</x-layouts.app>
