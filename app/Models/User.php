<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class)->withTimestamps();
    }

    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class)->withTimestamps();
    }

    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class);
    }

    public function assignRole(Role|string $role): static
    {
        $roleModel = $role instanceof Role
            ? $role
            : Role::query()->where('slug', $role)->orWhere('name', $role)->firstOrFail();

        $this->roles()->syncWithoutDetaching([$roleModel->id]);

        return $this;
    }

    public function givePermissionTo(Permission|string $permission): static
    {
        $permissionModel = $permission instanceof Permission
            ? $permission
            : Permission::query()->where('slug', $permission)->orWhere('name', $permission)->firstOrFail();

        $this->permissions()->syncWithoutDetaching([$permissionModel->id]);

        return $this;
    }

    public function hasRole(Role|string $role): bool
    {
        $value = $role instanceof Role ? $role->slug : $role;

        return $this->roles->contains(fn (Role $item) => $item->slug === $value || $item->name === $value);
    }

    public function hasAnyRole(array $roles): bool
    {
        foreach ($roles as $role) {
            if ($this->hasRole($role)) {
                return true;
            }
        }

        return false;
    }

    public function hasPermission(Permission|string $permission): bool
    {
        $value = $permission instanceof Permission ? $permission->slug : $permission;

        return $this->permissions->contains(fn (Permission $item) => $item->slug === $value || $item->name === $value)
            || $this->roles->contains(fn (Role $role) => $role->permissions->contains(
                fn (Permission $item) => $item->slug === $value || $item->name === $value
            ));
    }

    public function hasAnyPermission(array $permissions): bool
    {
        foreach ($permissions as $permission) {
            if ($this->hasPermission($permission)) {
                return true;
            }
        }

        return false;
    }

    public function allPermissions(): Collection
    {
        return $this->permissions
            ->merge($this->roles->flatMap(fn (Role $role) => $role->permissions))
            ->unique('id')
            ->values();
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
