<x-layouts.app title="Register" :seo="['title' => 'Register — MD Rukhumuddin Admin', 'description' => 'Create an administrator or contributor account.', 'robots' => 'noindex, nofollow']">
    <div class="hero min-h-screen px-4">
        <div class="card w-full max-w-lg bg-base-100 shadow-2xl" data-autofill="dark">
            <div class="card-body">
                <h1 class="card-title text-3xl">Create account</h1>
                <p class="text-sm text-base-content/70">New users are assigned the Contributor role by default.</p>

                <form method="POST" action="{{ route('register.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text">Name</span>
                        </div>
                        <input type="text" name="name" value="{{ old('name') }}" class="input input-bordered w-full" required autofocus>
                        @error('name')
                            <span class="mt-1 text-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text">Email</span>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" required>
                        @error('email')
                            <span class="mt-1 text-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text">Password</span>
                        </div>
                        <input type="password" name="password" class="input input-bordered w-full" required>
                    </label>

                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text">Confirm password</span>
                        </div>
                        <input type="password" name="password_confirmation" class="input input-bordered w-full" required>
                        @error('password')
                            <span class="mt-1 text-sm text-error">{{ $message }}</span>
                        @enderror
                    </label>

                    <button type="submit" class="btn btn-primary w-full">Register</button>
                </form>

                <p class="mt-4 text-sm">
                    Already registered?
                    <a href="{{ route('login') }}" class="link link-primary">Login</a>
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
