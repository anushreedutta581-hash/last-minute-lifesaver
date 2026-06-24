<?php
// process.php - Handles backend logic processing for user prompts

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user inputs to protect structural execution
    $user_prompt = isset($_POST['user_prompt']) ? htmlspecialchars(trim($_POST['user_prompt'])) : '';
    
    if (empty($user_prompt)) {
        header("Location: index.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Layout</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-900 text-slate-100 font-sans min-h-screen flex flex-col justify-between">

    <header class="border-b border-slate-800 bg-slate-950/50 backdrop-blur-md h-16 flex items-center px-6">
        <div class="text-xl font-bold tracking-tight text-indigo-400">⚡ Core AI Engine</div>
    </header>

    <main class="max-w-2xl mx-auto px-6 py-12 flex-grow w-full flex flex-col justify-center">
        <div class="bg-slate-950/40 border border-slate-800 rounded-2xl p-8 shadow-xl">
            <h2 class="text-xl font-bold text-slate-200 mb-4 flex items-center gap-2">
                <span class="w-2 h-2 rounded-full bg-amber-500 animate-ping"></span>
                Processing Payload Input...
            </h2>
            
            <div class="bg-slate-900 border border-slate-800 rounded-xl p-4 mb-6">
                <p class="text-xs text-slate-500 font-mono mb-1 uppercase tracking-wider">Raw Input Data:</p>
                <p class="text-sm text-slate-300 italic">"<?php echo $user_prompt; ?>"</p>
            </div>

            <div class="border-t border-slate-800 pt-6">
                <p class="text-sm text-slate-400 mb-4">
                    The backend endpoint successfully intercepted your text data. Ready for API module integrations.
                </p>
                <a href="index.php" class="inline-block bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold px-4 py-2 rounded-lg transition-all">
                    &larr; Return to Dashboard
                </a>
            </div>
        </div>
    </main>

    <footer class="border-t border-slate-800 py-4 bg-slate-950/30 text-center text-xs text-slate-600">
        Execution Terminal Stub Active.
    </footer>

</body>
</html>
<?php
} else {
    // If accessed directly via URL, bump back to home interface
    header("Location: index.php");
    exit();
}
?>