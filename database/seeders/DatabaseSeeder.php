<?php

namespace Database\Seeders;

use App\Models\Guide;
use App\Models\ProjectDatabase;
use App\Models\Report;
use App\Models\Server;
use App\Models\User;
use App\Models\Website;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $permissionGroups = [
            'Dashboard' => ['dashboard.view'],
            'Website' => ['website.view', 'website.create', 'website.update', 'website.delete'],
            'Server' => ['server.view', 'server.create', 'server.update', 'server.delete'],
            'Database' => ['database.view', 'database.create', 'database.update', 'database.delete'],
            'Guide' => ['guide.view', 'guide.create', 'guide.update', 'guide.delete'],
            'Report' => ['report.view', 'report.create', 'report.update', 'report.approve', 'report.reject', 'report.reply', 'report.resolve'],
            'My Reports' => ['my-report.view', 'my-report.create'],
            'Users' => ['user.view', 'user.create', 'user.update', 'user.delete', 'user.reset-password'],
            'Roles & Permissions' => ['role.view', 'role.create', 'role.update', 'role.delete', 'permission.manage'],
            'Notifications' => ['notification.view', 'notification.update', 'notification.delete'],
        ];

        foreach ($permissionGroups as $group => $permissions) {
            foreach ($permissions as $permission) {
                Permission::findOrCreate($permission, 'web');

                Permission::where('name', $permission)->update([
                    'label' => str($permission)->replace(['.', '-'], ' ')->title()->toString(),
                    'group' => $group,
                ]);
            }
        }

        Permission::whereNotIn('name', collect($permissionGroups)->flatten()->all())->delete();

        app(PermissionRegistrar::class)->forgetCachedPermissions();

        $superAdminRole = Role::findOrCreate('super admin', 'web');
        $adminRole = Role::findOrCreate('admin', 'web');
        $clientRole = Role::findOrCreate('client', 'web');

        Role::whereNotIn('name', ['super admin', 'admin', 'client'])->delete();

        Role::where('name', 'super admin')->update([
            'label' => 'Super Admin',
            'description' => 'Akses penuh untuk dashboard, master data, user, role, permission, report, dan notifikasi.',
        ]);

        Role::where('name', 'admin')->update([
            'label' => 'Admin',
            'description' => 'Akses operasional dashboard, website, server, database, guide, report, dan notifikasi.',
        ]);

        Role::where('name', 'client')->update([
            'label' => 'Client',
            'description' => 'Akses dashboard client, data layanan, guide, my reports, dan notifikasi.',
        ]);

        $superAdminPermissions = collect($permissionGroups)->flatten()->all();
        $adminPermissions = collect($permissionGroups)
            ->except(['Users', 'Roles & Permissions', 'My Reports'])
            ->flatten()
            ->all();
        $clientPermissions = collect($permissionGroups)
            ->only(['Dashboard', 'Website', 'Server', 'Database', 'Guide', 'My Reports', 'Notifications'])
            ->flatten()
            ->filter(fn (string $permission) => str($permission)->endsWith('.view') || in_array($permission, ['my-report.create', 'notification.update'], true))
            ->all();

        $superAdminRole->syncPermissions($superAdminPermissions);
        $adminRole->syncPermissions($adminPermissions);
        $clientRole->syncPermissions($clientPermissions);

        $superAdmin = User::updateOrCreate([
            'email' => 'superadmin@hktekno.test',
        ], [
            'name' => 'Super Admin HKTekno',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $admin = User::updateOrCreate([
            'email' => 'admin@hktekno.test',
        ], [
            'name' => 'Admin HKTekno',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $client = User::updateOrCreate([
            'email' => 'client@hktekno.test',
        ], [
            'name' => 'Client Demo',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $superAdmin->syncRoles(['super admin']);
        $admin->syncRoles(['admin']);
        $client->syncRoles(['client']);

        $server = Server::updateOrCreate([
            'name' => 'SG-Web-01',
        ], [
            'created_by' => $admin->id,
            'ip_address' => '46.168.121.100',
            'username' => 'deploy',
            'password' => 'secret',
            'root_password' => 'root-secret',
            'status' => 'online',
            'expires_at' => now()->addDays(21)->toDateString(),
            'description' => 'Server demo untuk data awal.',
        ]);

        $database = ProjectDatabase::updateOrCreate([
            'name' => 'akademik_prod',
        ], [
            'server_id' => $server->id,
            'created_by' => $admin->id,
            'username' => 'akademik_user',
            'password' => 'db-secret',
            'status' => 'online',
        ]);

        Website::updateOrCreate([
            'address' => 'akademik.hktekno.id',
        ], [
            'server_id' => $server->id,
            'database_connection_id' => $database->id,
            'created_by' => $admin->id,
            'name' => 'Portal Akademik',
            'status' => 'online',
            'expires_at' => now()->addDays(18)->toDateString(),
            'description' => 'Website demo untuk monitoring expired.',
        ]);

        Guide::updateOrCreate([
            'title' => 'Deploy website Laravel',
        ], [
            'created_by' => $admin->id,
            'slug' => 'deploy-website-laravel',
            'content' => 'Panduan deploy Laravel: upload source, atur .env, jalankan migration, dan cek permission storage.',
            'status' => 'published',
        ]);

        Report::updateOrCreate([
            'title' => 'Website Inventory Lab down',
            'user_id' => $client->id,
        ], [
            'assigned_to' => $admin->id,
            'type' => 'website',
            'urgency' => 'high',
            'status' => 'pending',
            'description' => 'Website tidak dapat diakses dari jaringan client.',
        ]);
    }
}
