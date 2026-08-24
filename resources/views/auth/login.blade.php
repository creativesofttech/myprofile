<x-layouts.app title="Login">
    <div class="hero min-h-screen px-4">
        <div class="card w-full max-w-md bg-base-100 shadow-2xl">
            <div class="card-body">
                <h1 class="card-title text-3xl">Sign in</h1>
                <p class="text-sm text-base-content/70">Access your profile dashboard with your account.</p>

                <form method="POST" action="{{ route('login.store') }}" class="mt-4 space-y-4">
                    @csrf

                    <label class="form-control w-full">
                        <div class="label">
                            <span class="label-text">Email</span>
                        </div>
                        <input type="email" name="email" value="{{ old('email') }}" class="input input-bordered w-full" required autofocus>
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

                    <label class="label cursor-pointer justify-start gap-3">
                        <input type="checkbox" name="remember" class="checkbox checkbox-sm">
                        <span class="label-text">Remember me</span>
                    </label>

                    <button type="submit" class="btn btn-primary w-full">Login</button>
                </form>

                <p class="mt-4 text-sm">
                    Need an account?
                    <a href="{{ route('register') }}" class="link link-primary">Register</a>
                </p>
            </div>
        </div>
    </div>
</x-layouts.app>
