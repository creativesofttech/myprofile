<x-layouts.app title="Dashboard">
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="navbar rounded-box bg-base-100 shadow-sm">
            <div class="flex-1">
                <a href="{{ route('dashboard') }}" class="btn btn-ghost text-xl">Profile Admin</a>
            </div>
            <div class="flex items-center gap-3">
                <span class="hidden text-sm text-base-content/70 md:inline">{{ $user->email }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline btn-sm">Logout</button>
                </form>
            </div>
        </div>

        <div class="mt-8 grid gap-6 lg:grid-cols-3">
            <div class="card bg-primary text-primary-content shadow-xl lg:col-span-2">
                <div class="card-body">
                    <div class="badge badge-outline">Authenticated</div>
                    <h1 class="card-title text-4xl">{{ $user->name }}</h1>
                    <p>Your custom in-house roles and permissions system is active.</p>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">Assigned Roles</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($user->roles as $role)
                            <span class="badge badge-secondary badge-lg">{{ $role->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl lg:col-span-2">
                <div class="card-body">
                    <h2 class="card-title">Resolved Permissions</h2>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($user->allPermissions() as $permission)
                            <span class="badge badge-outline">{{ $permission->name }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card bg-base-100 shadow-xl">
                <div class="card-body">
                    <h2 class="card-title">Example Access Rules</h2>
                    <ul class="space-y-2 text-sm text-base-content/80">
                        <li>Admins can manage users and roles.</li>
                        <li>Editors can edit and publish content.</li>
                        <li>Contributors can submit content.</li>
                        <li>Moderators can moderate the community.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app>
