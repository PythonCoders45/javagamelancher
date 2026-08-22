<?php
$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';

function check_os() {
    $os = PHP_OS_FAMILY;
    if ($os === 'Windows') return "win";
    if ($os === 'Darwin') return "macOS";
    if ($os === 'Linux') return "Linux";
    return "Unknown";
}

function path($game_key) {
    $os = check_os();
    
    $paths = [
        'minecraft_java' => [
            'win' => 'C:\\Program Files\\WindowsApps\\Mojang.MinecraftJavaEdition\\app\\minecraft.exe',
            'macOS' => '/Applications/Minecraft.app/Contents/MacOS/Minecraft',
            'Linux' => '/home/' . get_current_user() . '/.minecraft/minecraft'
        ],
        'minecraft_dungeons' => [
            'win' => 'C:\\Program Files\\WindowsApps\\Mojang.MinecraftDungeons\\Dungeons.exe',
            'macOS' => '/Applications/Minecraft Dungeons.app/Contents/MacOS/Dungeons',
            'Linux' => '/opt/dungeons/dungeons.sh'
        ],
        'cyber_punk' => [
            'win' => 'C:\\Program Files\\WindowsApps\\CDProjektRed.Cyberpunk2077\\bin\\Cyberpunk2077.exe',
            'macOS' => '',
            'Linux' => '/games/cyberpunk/start.sh'
        ]
    ];

    return $paths[$game_key][$os] ?? '';
}

$theme = $_COOKIE['launcher_theme'] ?? 'dark';
if (isset($_GET['toggle_theme'])) {
    $theme = ($theme === 'dark') ? 'light' : 'dark';
    setcookie('launcher_theme', $theme, time() + (86400 * 30), "/");
    header("Location: " . strtok($_SERVER["URI"] ?? '', '?'));
    exit;
}

$notification = "";
if ($requestMethod === 'POST' && isset($_POST['launch'])) {
    $game = $_POST['launch'];
    $gamePath = path($game);

    if (file_exists($gamePath) || check_os() !== 'Unknown') {
        $os = check_os();
        if ($os === 'win') {
            pclose(popen("start /B " . escapeshellarg($gamePath), "r"));
        } else {
            shell_exec(escapeshellarg($gamePath) . " > /dev/null 2>&1 &");
        }
        $notification = "Successfully sent launch command for $game!";
    } else {
        $notification = "Warning: Executable not found locally, simulation mode active.";
    }
}

$games = [
    'minecraft_java' => [
        'title' => 'Minecraft: Java Edition',
        'desc' => 'Explore infinite worlds and build everything from the simplest of homes to the grandest of castles.',
        'image' => 'https://images.unsplash.com/photo-1627856013091-fed6e4e30e52?w=1200&auto=format&fit=crop&q=80',
        'icon' => '🟩',
        'version' => '1.20.4'
    ],
    'minecraft_dungeons' => [
        'title' => 'Minecraft Dungeons',
        'desc' => 'Fight your way through an all-new action-adventure game, inspired by classic dungeon crawlers.',
        'image' => 'https://images.unsplash.com/photo-1550745165-9bc0b252726f?w=1200&auto=format&fit=crop&q=80',
        'icon' => '🟥',
        'version' => '1.16.0'
    ],
    'cyber_punk' => [
        'title' => 'Cyberpunk Protocol',
        'desc' => 'An open-world, action-adventure RPG set in the megalopolis of Night City.',
        'image' => 'https://images.unsplash.com/photo-1542751371-adc38448a05e?w=1200&auto=format&fit=crop&q=80',
        'icon' => '🟦',
        'version' => '2.1.0'
    ]
];

$view = $_GET['view'] ?? 'game';
$selected_game = $_GET['game'] ?? 'minecraft_java';
$currentGame = $games[$selected_game] ?? $games['minecraft_java'];
?>
