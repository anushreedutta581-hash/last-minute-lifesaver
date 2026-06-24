<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Last-Minute Life Saver AI</title>
    <!-- Tailwind CSS for modern responsive utility design -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex flex-col justify-between">

    <!-- Header Navigation -->
    <header class="border-b border-slate-800 bg-slate-950/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="text-xl font-bold tracking-tight text-indigo-400">
                ⚡ Last-Minute Life Saver AI
            </div>
            <div class="text-xs text-slate-400 bg-slate-800 px-3 py-1 rounded-full">
                v1.0.0
            </div>
        </div>
    </header>

    <!-- Main Section -->
    <main class="max-w-4xl mx-auto px-6 py-16 flex-grow flex flex-col items-center justify-center text-center">
        <!-- Status Indicator -->
        <div class="flex items-center gap-2 mb-6 px-4 py-1.5 rounded-full bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 text-xs font-semibold uppercase tracking-wider animate-pulse">
            <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
            System Core Active
        </div>

        <!-- Heading -->
        <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
            The Last-Minute Life Saver AI App is initializing...
        </h1>

        <p class="text-slate-400 max-w-md mb-8 text-sm md:text-base leading-relaxed">
            The backend engine has booted up successfully on XAMPP. Ready to connect your AI prompt logic and components.
        </p>

        <!-- Interactive Form Input -->
        <div class="w-full max-w-xl bg-slate-950/40 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm shadow-xl">
            <form action="process.php" method="POST" class="flex flex-col gap-4">
                <label for="prompt" class="text-left text-xs font-semibold text-slate-400 uppercase tracking-wider block">
                    Describe your problem or topic:
                </label>
                <textarea 
                    id="prompt" 
                    name="user_prompt" 
                    rows="4" 
                    placeholder="Type your last-minute topic or query here..." 
                    class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 transition-all resize-none"
                    required></textarea>
                
                <button 
                    type="submit" 
                    class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-medium text-sm py-3 px-4 rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.99]">
                    Generate Lifesaver Solution ✨
                </button>
            </form>
        </div>

        <!-- Dynamic Server Status Box -->
        <div class="text-xs text-slate-500 border border-slate-800 rounded-lg bg-slate-950 px-4 py-3 mt-8 flex items-center gap-2">
            <span>Environment Localhost | Server Init Time: <strong><?php echo date('H:i:s'); ?></strong></span>
        </div>
    </main>

    <!-- Footer -->
    <footer class="border-t border-slate-800 py-6 bg-slate-950/30 text-center text-xs text-slate-500">
        &copy; <?php echo date('Y'); ?> Last-Minute Life Saver AI. All system logs green.
    </footer>

</body>
</html>