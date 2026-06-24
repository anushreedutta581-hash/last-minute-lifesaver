<?php
// index.php - Complete Dashboard (Form + Fixed Deadline + Live History)
require_once 'config.php';

// Fetch all saved tasks sorted by the closest deadline first
$query = "SELECT * FROM tasks ORDER BY deadline ASC";
$result = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Last-Minute Life Saver AI</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Forces the native browser calendar picker icon to fill the entire input space and stay invisible/clickable */
        input[type="datetime-local"]::-webkit-calendar-picker-indicator {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: auto;
            height: auto;
            color: transparent;
            background: transparent;
            cursor: pointer;
            z-index: 20;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex flex-col justify-between">

    <header class="border-b border-slate-800 bg-slate-950/50 backdrop-blur-md sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 h-16 flex items-center justify-between">
            <div class="text-xl font-bold tracking-tight text-indigo-400 flex items-center gap-2">
                ⚡ Last-Minute Life Saver AI
            </div>
            <span class="text-xs text-slate-400 bg-slate-800 px-3 py-1 rounded-full font-mono">Challenge Phase v1.2</span>
        </div>
    </header>

    <main class="max-w-4xl mx-auto px-6 py-12 flex-grow w-full flex flex-col items-center">
        
        <div class="text-center mb-10">
            <div class="inline-flex items-center gap-2 mb-4 px-4 py-1.5 rounded-full bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs font-semibold uppercase tracking-wider">
                <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                Proactive Action Engine Online
            </div>
            <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-3 bg-gradient-to-r from-white via-slate-200 to-slate-400 bg-clip-text text-transparent">
                Rescue Your Deadlines.
            </h1>
            <p class="text-slate-400 max-w-lg mx-auto text-sm md:text-base">
                Stop looking at passive alerts. Feed your critical assignment or business commitment into the AI to generate an immediate, realistic execution plan.
            </p>
        </div>

        <div class="w-full max-w-2xl bg-slate-950/40 border border-slate-800 rounded-2xl p-6 md:p-8 backdrop-blur-sm shadow-2xl mb-12">
            <form action="process.php" method="POST" class="space-y-5">
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">What is the commitment?</label>
                        <input type="text" name="task_name" placeholder="e.g., Advanced Database Assignment" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-indigo-500 transition-all" required>
                    </div>
                    
                    <div>
                        <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">Your Focus Profile</label>
                        <select name="user_role" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-all" required>
                            <option value="Student">Academic Student</option>
                            <option value="Professional">Industry Professional</option>
                            <option value="Entrepreneur">Startup Entrepreneur</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">When is the absolute hard deadline?</label>
                    <input type="datetime-local" name="deadline" class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 focus:outline-none focus:border-indigo-500 transition-all relative z-10 cursor-pointer" required>
                </div>

                <div>
                    <label class="text-xs font-semibold text-slate-400 uppercase tracking-wider block mb-2">Contextual roadblocks or current status (Optional)</label>
                    <textarea name="task_details" rows="3" placeholder="e.g., Haven't started coding yet. Stuck on system architectural normalization requirements..." class="w-full bg-slate-900 border border-slate-800 rounded-xl px-4 py-3 text-sm text-slate-100 placeholder-slate-600 focus:outline-none focus:border-indigo-500 transition-all resize-none"></textarea>
                </div>

                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-sm py-3.5 px-4 rounded-xl transition-all shadow-lg shadow-indigo-600/20 active:scale-[0.99] flex items-center justify-center gap-2">
                    Prioritize & Generate Action Blueprint ✨
                </button>
            </form>
        </div>

        <div class="w-full max-w-2xl">
            <h2 class="text-sm font-bold text-slate-400 uppercase tracking-wider mb-4 flex items-center gap-2">
                📂 Active Lifesaver Blueprints (<?php echo $result->num_rows; ?>)
            </h2>
            
            <?php if ($result->num_rows > 0): ?>
                <div class="space-y-3">
                    <?php while($row = $result->fetch_assoc()): ?>
                        <div class="bg-slate-950/60 border border-slate-800/80 rounded-xl p-5 flex items-center justify-between gap-4 hover:border-slate-700 transition-all">
                            <div>
                                <span class="text-xs font-bold uppercase tracking-wider px-2 py-0.5 rounded text-amber-400 bg-amber-500/10 border border-amber-500/20">
                                    <?php echo htmlspecialchars($row['ai_priority_level']); ?>
                                </span>
                                <h3 class="text-base font-semibold text-slate-200 mt-2"><?php echo htmlspecialchars($row['task_name']); ?></h3>
                                <p class="text-xs text-slate-500 mt-1">
                                    Profile: <span class="text-slate-400 font-medium"><?php echo htmlspecialchars($row['user_role']); ?></span> | 
                                    Cutoff: <span class="text-indigo-400 font-medium"><?php echo date('M d, h:i A', strtotime($row['deadline'])); ?></span>
                                </p>
                            </div>
                            
                            <div class="text-right flex-shrink-0">
                                <span class="text-xs text-emerald-400 bg-emerald-500/10 px-3 py-1.5 rounded-lg border border-emerald-500/20 font-medium">
                                    Plan Active
                                </span>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <div class="border border-dashed border-slate-800 rounded-xl p-8 text-center text-sm text-slate-500">
                    No active deadlines queued yet. Inject your first commitment above!
                </div>
            <?php endif; ?>
        </div>

    </main>

    <footer class="border-t border-slate-800 py-6 bg-slate-950/30 text-center text-xs text-slate-500">
        &copy; 2026 Last-Minute Life Saver AI. Built for BlockseBlock Platform Evaluation.
    </footer>

</body>
</html>