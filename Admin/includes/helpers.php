<?php
/**
 * Small helpers for admin CRUD pages.
 *
 * Image-storage convention:
 *   - DB stores just the bare filename (e.g. "1712345_abc.jpg")
 *   - Physical file lives in project-root /uploads/<subdir>/<filename>
 *   - For public pages the URL is  "uploads/<subdir>/<filename>"
 *   - For Admin pages (one level deeper) the URL is "../uploads/<subdir>/<filename>"
 *   - Legacy/seed images shipped with BCC live in /img/<filename> — we fall back there
 *     automatically when the uploads/ copy doesn't exist.
 */

/**
 * Handle an uploaded file. Returns the bare filename saved to disk, or '' on failure.
 * Relies on client-side image-resize.js to pre-compress to ~100KB, but we still
 * accept reasonable originals here.
 */
function admin_upload_image($field, $subdir = '') {
    if (empty($_FILES[$field]) || !is_uploaded_file($_FILES[$field]['tmp_name'])) return '';
    if (!empty($_FILES[$field]['error']) && $_FILES[$field]['error'] !== UPLOAD_ERR_OK) return '';

    $origName = $_FILES[$field]['name'] ?? '';
    $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
    if (!in_array($ext, ['jpg','jpeg','png','gif','webp'])) return '';

    // All admin-uploaded files live in a single flat /uploads/ folder. This
    // matches how the legacy BCC Admin/imageUpload/uploads/ worked and lets
    // pages load via a consistent URL prefix.
    $root = realpath(__DIR__ . '/../../');
    if (!$root) return '';
    $dir = $root . DIRECTORY_SEPARATOR . 'uploads';
    if (!is_dir($dir)) @mkdir($dir, 0777, true);
    if (!is_dir($dir) || !is_writable($dir)) return '';

    $fname = time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest  = $dir . DIRECTORY_SEPARATOR . $fname;
    if (!@move_uploaded_file($_FILES[$field]['tmp_name'], $dest)) return '';
    return $fname;
}

/**
 * Build a URL to display a stored image from inside Admin/ pages.
 * Accepts either bare filename ("abc.jpg") or legacy path ("uploads/shops/abc.jpg" or "abc.jpg" referring to /img).
 */
function admin_img_url($filename, $subdir = '') {
    if (!$filename) return '../img/NoImage.jpg';
    if (strpos($filename, 'http') === 0) return $filename;
    if (strpos($filename, 'uploads/') === 0) return '../' . $filename;
    if (strpos($filename, '/') !== false)    return '../' . ltrim($filename, '/');

    $root = realpath(__DIR__ . '/../../');
    // New uploads live at /uploads/<filename>
    if ($root && file_exists($root . '/uploads/' . $filename))           return '../uploads/' . $filename;
    // Legacy subdir'd uploads (pre-flat)
    if ($subdir !== '' && $root && file_exists($root . '/uploads/' . trim($subdir, '/') . '/' . $filename))
        return '../uploads/' . trim($subdir, '/') . '/' . $filename;
    // BCC seed images shipped in /img/
    if ($root && file_exists($root . '/img/' . $filename))               return '../img/' . $filename;
    return '../uploads/' . $filename;
}

// Backward-compat alias used by some early pages.
if (!function_exists('admin_img_src')) {
    function admin_img_src($filename, $subdir = '') { return admin_img_url($filename, $subdir); }
}

/**
 * Build a public URL (used from the citizen-facing pages) for a stored filename.
 */
function public_img_url($filename, $subdir = '') {
    if (!$filename) return 'img/NoImage.jpg';
    if (strpos($filename, 'http') === 0) return $filename;
    if (strpos($filename, 'uploads/') === 0) return $filename;
    if (strpos($filename, '/') !== false)    return ltrim($filename, '/');

    $root = realpath(__DIR__ . '/../../');
    if ($root && file_exists($root . '/uploads/' . $filename))           return 'uploads/' . $filename;
    if ($subdir !== '' && $root && file_exists($root . '/uploads/' . trim($subdir, '/') . '/' . $filename))
        return 'uploads/' . trim($subdir, '/') . '/' . $filename;
    if ($root && file_exists($root . '/img/' . $filename))               return 'img/' . $filename;
    return 'uploads/' . $filename;
}

/** Standard CSRF-lite: just check action param exists + method. */
function require_post() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        flash_set('danger', 'Invalid request.');
        return false;
    }
    return true;
}

/** Safe int list from $_POST */
function post_ids($key = 'ids') {
    $v = $_POST[$key] ?? [];
    if (!is_array($v)) return [];
    return array_filter(array_map('intval', $v));
}
