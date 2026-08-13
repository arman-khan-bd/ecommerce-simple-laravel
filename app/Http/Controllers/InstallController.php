<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\File;

class InstallController extends Controller
{
    /**
     * Show the cPanel Auto Installer Wizard
     */
    public function showInstall()
    {
        // If app is already installed, redirect to login
        if (File::exists(storage_path('installed.lock'))) {
            return redirect()->route('login')->with('info', 'Application is already installed.');
        }

        return view('install.index');
    }

    /**
     * Process cPanel Database configuration & Admin Account creation
     */
    public function processInstall(Request $request)
    {
        if (File::exists(storage_path('installed.lock'))) {
            return redirect()->route('login')->with('info', 'Application is already installed.');
        }

        $request->validate([
            'db_host' => 'required|string',
            'db_port' => 'required|string',
            'db_database' => 'required|string',
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
            'admin_name' => 'required|string|max:255',
            'admin_email' => 'required|email|max:255',
            'admin_password' => 'required|string|min:6|confirmed',
        ]);

        // 1. Test cPanel MySQL Database connection dynamically
        try {
            $config = [
                'driver' => 'mysql',
                'host' => $request->db_host,
                'port' => $request->db_port,
                'database' => $request->db_database,
                'username' => $request->db_username,
                'password' => $request->db_password ?? '',
                'charset' => 'utf8mb4',
                'collation' => 'utf8mb4_unicode_ci',
                'prefix' => '',
                'strict' => false,
            ];

            Config::set('database.connections.cpanel_test', $config);
            DB::purge('cpanel_test');
            DB::connection('cpanel_test')->getPdo();
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'cPanel Database Connection Failed: ' . $e->getMessage());
        }

        // 2. Update .env file with new MySQL Database Credentials
        $this->updateEnvFile([
            'DB_HOST' => $request->db_host,
            'DB_PORT' => $request->db_port,
            'DB_DATABASE' => $request->db_database,
            'DB_USERNAME' => $request->db_username,
            'DB_PASSWORD' => '"' . ($request->db_password ?? '') . '"',
        ]);

        // 3. Set dynamic runtime default database config & run Artisan Migrations & Seeders
        Config::set('database.connections.mysql', $config);
        Config::set('database.default', 'mysql');
        DB::purge('mysql');

        try {
            Artisan::call('migrate:fresh', ['--force' => true]);
            
            // Seed initial data if tables empty
            if (\App\Models\Category::count() === 0) {
                \App\Models\Category::create(['name' => 'Mobile & Smart Phones', 'slug' => 'mobile-smart-phones', 'icon' => 'fa-solid fa-mobile-screen-button']);
                \App\Models\Category::create(['name' => 'Laptops & Computers', 'slug' => 'laptops-computers', 'icon' => 'fa-solid fa-laptop']);
                \App\Models\Category::create(['name' => 'Wireless Headphones', 'slug' => 'wireless-headphones', 'icon' => 'fa-solid fa-headphones']);
            }

            if (\App\Models\Theme::count() === 0) {
                \App\Models\Theme::create([
                    'name' => 'Apex Modern Indigo (Default)',
                    'slug' => 'apex-indigo',
                    'description' => 'Sleek dark violet & indigo storefront theme.',
                    'primary_color' => '#4f46e5',
                    'secondary_color' => '#6366f1',
                    'accent_color' => '#f59e0b',
                    'button_color' => '#4f46e5',
                    'font_color' => '#0f172a',
                    'font_style' => 'Plus Jakarta Sans',
                    'bg_color' => '#f8fafc',
                    'color_mode' => 'light',
                    'dark_bg' => '#151521',
                    'preview_image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?auto=format&fit=crop&w=600&q=80',
                    'is_active' => true,
                ]);
            }
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Database Migration Failed: ' . $e->getMessage());
        }

        // 4. Create the Master Administrator Account
        try {
            User::create([
                'name' => $request->admin_name,
                'email' => $request->admin_email,
                'password' => Hash::make($request->admin_password),
                'is_admin' => true,
            ]);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Failed to create Administrator: ' . $e->getMessage());
        }

        // 5. Create installed.lock file to permanently finalize installer
        File::put(storage_path('installed.lock'), 'Installed on ' . date('Y-m-d H:i:s'));
        File::put(storage_path('admin.lock'), 'Admin account created');

        // Clear cache
        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        // Redirect directly to login page with success notification
        return redirect()->route('login')->with('success', '🎉 cPanel Installation completed successfully! You can now log in with your Administrator credentials.');
    }

    /**
     * Helper to write values into .env file
     */
    private function updateEnvFile(array $data)
    {
        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            if (File::exists(base_path('.env.example'))) {
                File::copy(base_path('.env.example'), $envPath);
            } else {
                return;
            }
        }

        $envContent = File::get($envPath);

        foreach ($data as $key => $value) {
            $pattern = "/^{$key}=.*/m";
            if (preg_match($pattern, $envContent)) {
                $envContent = preg_replace($pattern, "{$key}={$value}", $envContent);
            } else {
                $envContent .= "\n{$key}={$value}";
            }
        }

        File::put($envPath, $envContent);
    }
}
