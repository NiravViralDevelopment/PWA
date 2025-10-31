# Roles and Permissions Setup Complete! ✅

## What's Been Set Up

### Roles Created:
1. **Super Admin** - Full access to everything
2. **Manager** - Can manage users and blogs (except delete operations)
3. **User** - Can only view blogs

### Permissions Created:

**User Management:**
- `view users`
- `create users`
- `edit users`
- `delete users`

**Blog Management:**
- `view blogs`
- `create blogs`
- `edit blogs`
- `delete blogs`
- `publish blogs`

### Permission Assignments:

- **Super Admin**: All permissions (9 total)
- **Manager**: 
  - view users, create users, edit users
  - view blogs, create blogs, edit blogs, publish blogs
- **User**: 
  - view blogs only

### Users Created:

1. **Super Admin**
   - Email: `superadmin@example.com`
   - Password: `password`
   - Role: super admin

2. **Manager**
   - Email: `manager@example.com`
   - Password: `password`
   - Role: manager

3. **Regular User**
   - Email: `user@example.com`
   - Password: `password`
   - Role: user

## How to Run Migrations and Seeders

```bash
# Run migrations
php artisan migrate

# Run seeders
php artisan db:seed

# Or run specific seeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=PermissionSeeder
```

## Usage Examples

### In Controllers:

```php
use Illuminate\Support\Facades\Auth;

// Check if user has role
if (Auth::user()->hasRole('super admin')) {
    // User is super admin
}

// Check if user has permission
if (Auth::user()->can('create users')) {
    // User can create users
}

// Check multiple roles
if (Auth::user()->hasAnyRole(['super admin', 'manager'])) {
    // User is either super admin or manager
}
```

### In Routes (using middleware):

```php
Route::middleware(['auth', 'role:super admin'])->group(function () {
    // Only super admin can access
});

Route::middleware(['auth', 'permission:create users'])->group(function () {
    // Users with 'create users' permission can access
});
```

### In Blade Templates:

```blade
@can('create users')
    <a href="/users/create">Create User</a>
@endcan

@role('super admin')
    <a href="/admin">Admin Panel</a>
@endrole

@hasrole('manager')
    <p>You are a manager</p>
@endhasrole
```

### Programmatically Assign Roles:

```php
$user = User::find(1);
$user->assignRole('manager');

// Or assign multiple roles
$user->assignRole(['manager', 'user']);
```

### Programmatically Give Permissions:

```php
$user = User::find(1);
$user->givePermissionTo('create blogs');

// Or give multiple permissions
$user->givePermissionTo(['create blogs', 'edit blogs']);
```

### Check Permissions:

```php
$user = Auth::user();

// Check single permission
if ($user->can('delete users')) {
    // User can delete users
}

// Check multiple permissions
if ($user->hasAnyPermission(['create users', 'edit users'])) {
    // User has at least one permission
}

// Check if user has all permissions
if ($user->hasAllPermissions(['create users', 'edit users'])) {
    // User has all permissions
}
```

## Notes

- All users have password: `password` (change in production!)
- The system uses **Spatie Laravel Permission** package
- Permissions are assigned to roles, and users get permissions through their roles
- You can also assign permissions directly to users if needed
- All roles and permissions use `guard_name` = 'web'

## Next Steps

1. Run the migrations and seeders
2. Test login with different users
3. Protect your routes with role/permission middleware
4. Customize permissions as needed for your application

