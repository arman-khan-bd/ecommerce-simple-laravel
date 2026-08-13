<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>cPanel Application Setup Wizard - ApexMarket</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex items-center justify-center p-4">

    <div class="max-w-2xl w-full bg-slate-950 border border-slate-800 rounded-3xl p-6 sm:p-10 shadow-2xl space-y-8 my-8 relative overflow-hidden">
        
        <!-- Top Gradient Glow Effect -->
        <div class="absolute -top-24 -left-24 w-72 h-72 bg-indigo-600/30 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-24 -right-24 w-72 h-72 bg-emerald-600/20 rounded-full blur-3xl pointer-events-none"></div>

        <!-- Header Banner -->
        <div class="text-center space-y-2 relative">
            <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-indigo-600/20 text-indigo-400 border border-indigo-500/30 mb-2 shadow-inner">
                <i class="fa-solid fa-server text-2xl"></i>
            </div>
            <h1 class="text-2xl sm:text-3xl font-black tracking-tight text-white">cPanel Installation Wizard</h1>
            <p class="text-xs text-slate-400 max-w-md mx-auto">Configure your cPanel MySQL Database credentials and set up the primary Administrator Account</p>
        </div>

        @if(session('error'))
            <div class="p-4 bg-rose-500/10 border border-rose-500/30 rounded-2xl text-rose-400 text-xs font-semibold flex items-start gap-3">
                <i class="fa-solid fa-triangle-exclamation text-base mt-0.5 shrink-0"></i>
                <div class="leading-relaxed">{{ session('error') }}</div>
            </div>
        @endif

        <form action="{{ route('install.process') }}" method="POST" class="space-y-6 relative">
            @csrf

            <!-- Section 1: cPanel Database Credentials -->
            <div class="space-y-4 bg-slate-900/60 p-5 rounded-2xl border border-slate-800">
                <h2 class="text-sm font-extrabold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
                    <i class="fa-solid fa-database text-indigo-400"></i> Step 1: cPanel MySQL Database Configuration
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-bold text-slate-300 mb-1">Database Host *</label>
                        <input type="text" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" required placeholder="127.0.0.1 or localhost" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Port *</label>
                        <input type="text" name="db_port" value="{{ old('db_port', '3306') }}" required class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Database Name *</label>
                    <input type="text" name="db_database" value="{{ old('db_database', 'ecomm') }}" required placeholder="cpaneluser_dbname" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Database User *</label>
                        <input type="text" name="db_username" value="{{ old('db_username', 'root') }}" required placeholder="cpaneluser_dbuser" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Database Password</label>
                        <input type="password" name="db_password" placeholder="MySQL user password" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Section 2: Master Administrator Setup -->
            <div class="space-y-4 bg-slate-900/60 p-5 rounded-2xl border border-slate-800">
                <h2 class="text-sm font-extrabold text-white flex items-center gap-2 border-b border-slate-800 pb-3">
                    <i class="fa-solid fa-user-shield text-emerald-400"></i> Step 2: Master Administrator Account
                </h2>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Full Name *</label>
                    <input type="text" name="admin_name" value="{{ old('admin_name', 'Apex Super Admin') }}" required placeholder="Administrator Name" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-300 mb-1">Admin Email Address *</label>
                    <input type="email" name="admin_email" value="{{ old('admin_email', 'admin@apexmarket.com') }}" required placeholder="admin@domain.com" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Password *</label>
                        <input type="password" name="admin_password" required placeholder="Minimum 6 characters" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-300 mb-1">Confirm Password *</label>
                        <input type="password" name="admin_password_confirmation" required placeholder="Repeat password" class="w-full bg-slate-950 border border-slate-800 rounded-xl px-3.5 py-2.5 text-xs font-bold text-white focus:outline-none focus:border-indigo-500">
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" onclick="this.innerHTML='<i class=\'fa-solid fa-spinner fa-spin mr-2\'></i> Installing & Migrating cPanel Database...'; this.disabled=true; this.form.submit();" class="w-full bg-gradient-to-r from-indigo-600 to-brand-600 hover:from-indigo-500 hover:to-brand-500 text-white font-black py-4 rounded-2xl text-sm shadow-xl shadow-indigo-600/30 transition-all flex items-center justify-center gap-2">
                Run Auto-Migrate & Complete Setup <i class="fa-solid fa-arrow-right-long text-xs ml-1"></i>
            </button>

            <p class="text-[11px] text-center text-slate-500 font-semibold">
                This wizard will test the database, update your <code class="text-indigo-400">.env</code> file, execute fresh migrations, seed defaults, and redirect directly to the login page.
            </p>
        </form>
    </div>

</body>
</html>
