<?php
require_once __DIR__ . '/database.php';

/**
 * Retrieve cached site settings from database.
 *
 * @return array{theme_mode:string}
 */
function getSiteSettings()
{
    static $settings = null;

    if ($settings !== null) {
        return $settings;
    }

    $settings = [
        'theme_mode' => 'light',
    ];

    try {
        $conn = getDBConnection();
        $result = $conn->query("SELECT theme_mode FROM site_settings WHERE id = 1 LIMIT 1");

        if ($result && $row = $result->fetch_assoc()) {
            $settings['theme_mode'] = $row['theme_mode'] ?? 'light';
        }

        $conn->close();
    } catch (Exception $e) {
        error_log('Site settings error: ' . $e->getMessage());
    }

    return $settings;
}

/**
 * Get the active theme mode (light/dark).
 */
function getThemeMode(): string
{
    $settings = getSiteSettings();
    return in_array($settings['theme_mode'], ['light', 'dark'], true)
        ? $settings['theme_mode']
        : 'light';
}

/**
 * Update the active theme mode.
 *
 * @throws InvalidArgumentException
 */
function updateThemeMode(string $mode): void
{
    $mode = strtolower($mode);
    if (!in_array($mode, ['light', 'dark'], true)) {
        throw new InvalidArgumentException('Invalid theme mode.');
    }

    $conn = getDBConnection();
    $stmt = $conn->prepare("
        INSERT INTO site_settings (id, theme_mode)
        VALUES (1, ?)
        ON DUPLICATE KEY UPDATE theme_mode = VALUES(theme_mode)
    ");

    $stmt->bind_param('s', $mode);
    $stmt->execute();
    $stmt->close();
    $conn->close();
}
?>




