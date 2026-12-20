<?php
/**
 * 自托管头像输出：/usr/plugins/LocalAvatar/avatar.php?h=<md5>
 * 不启动 Typecho，只读文件；没有上传过就本地生成一张图案，绝不请求外部服务。
 */

@ini_set('display_errors', '0');
while (ob_get_level() > 0) {
    @ob_end_clean();
}

$dir = dirname(dirname(dirname(dirname(__FILE__)))) . '/usr/uploads/avatar';

$h = isset($_GET['h']) ? (string)$_GET['h'] : '';
$h = preg_replace('/[?&].*$/', '', $h);

if (!preg_match('/^[a-f0-9]{32}$/', $h)) {
    $h = md5('');
}

$config = array('fallback' => 'identicon', 'size' => 256);
$cfgFile = $dir . '/.config.json';
if (is_file($cfgFile)) {
    $raw = json_decode((string)@file_get_contents($cfgFile), true);
    if (is_array($raw)) {
        $config = array_merge($config, $raw);
    }
}

$size = (int)$config['size'];
$size = max(64, min(1024, $size ? $size : 256));

$file = $dir . '/' . $h . '.png';

if (!is_file($file)) {
    if (isset($config['fallback']) && 'gravatar' === $config['fallback']) {
        header('Cache-Control: no-store');
        header('Location: https://secure.gravatar.com/avatar/' . $h . '?s=' . $size . '&d=mm', true, 302);
        exit;
    }
    if (!function_exists('imagecreatetruecolor') || !is_dir($dir) && !@mkdir($dir, 0755, true)) {
        header('Content-Type: image/svg+xml; charset=UTF-8');
        header('Cache-Control: no-store');
        echo '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '">'
            . '<rect width="100%" height="100%" fill="#e9edf1"/></svg>';
        exit;
    }
    localavatar_make_identicon($h, $size, $file);
}

if (!is_file($file)) {
    header('Content-Type: image/svg+xml; charset=UTF-8');
    header('Cache-Control: no-store');
    echo '<svg xmlns="http://www.w3.org/2000/svg" width="' . $size . '" height="' . $size . '">'
        . '<rect width="100%" height="100%" fill="#e9edf1"/></svg>';
    exit;
}

$mtime = filemtime($file);
$etag  = '"' . md5($h . $mtime . filesize($file)) . '"';

header('Content-Type: image/png');
header('Cache-Control: public, max-age=300');
header('Last-Modified: ' . gmdate('D, d M Y H:i:s', $mtime) . ' GMT');
header('ETag: ' . $etag);

if (
    (isset($_SERVER['HTTP_IF_NONE_MATCH']) && trim($_SERVER['HTTP_IF_NONE_MATCH']) === $etag)
    || (isset($_SERVER['HTTP_IF_MODIFIED_SINCE'])
        && @strtotime($_SERVER['HTTP_IF_MODIFIED_SINCE']) >= $mtime)
) {
    http_response_code(304);
    exit;
}

header('Content-Length: ' . filesize($file));
readfile($file);
exit;

/**
 * 按 hash 生成对称图案（类似 GitHub 的 identicon），结果落盘缓存
 */
function localavatar_make_identicon($hash, $size, $file)
{
    $cells = 5;
    $cell  = (int)floor($size / $cells);
    $size  = $cell * $cells;

    $img = imagecreatetruecolor($size, $size);
    imagealphablending($img, true);

    $r = hexdec(substr($hash, 0, 2));
    $g = hexdec(substr($hash, 2, 2));
    $b = hexdec(substr($hash, 4, 2));

    $bg = imagecolorallocate($img, 240, 243, 246);
    imagefilledrectangle($img, 0, 0, $size, $size, $bg);

    $fg = imagecolorallocate($img, (int)($r * 0.65), (int)($g * 0.65), (int)($b * 0.65));

    for ($y = 0; $y < $cells; $y++) {
        for ($x = 0; $x < 3; $x++) {
            $idx = $y * 3 + $x;
            $byte = hexdec(substr($hash, ($idx % 16) * 2, 2));
            if ($byte % 2 === 1) {
                $px = $x * $cell;
                $py = $y * $cell;
                imagefilledrectangle($img, $px, $py, $px + $cell - 1, $py + $cell - 1, $fg);
                if ($x < 2) {
                    $mx = ($cells - 1 - $x) * $cell;
                    imagefilledrectangle($img, $mx, $py, $mx + $cell - 1, $py + $cell - 1, $fg);
                }
            }
        }
    }

    $tmp = $file . '.tmp';
    $saved = @imagepng($img, $tmp, 6);
    imagedestroy($img);

    if ($saved) {
        @rename($tmp, $file);
        @chmod($file, 0644);
    } else {
        @unlink($tmp);
    }
}
