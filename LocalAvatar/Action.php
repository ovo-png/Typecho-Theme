<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * 头像上传/删除接口：POST /index.php/action/localavatar
 */
class LocalAvatar_Action extends Typecho_Widget implements Widget_Interface_Do
{
    public function action()
    {
        $this->reply = array('ok' => false, 'msg' => '未知错误');

        $user = Typecho_Widget::widget('Widget_User');
        if (!$user->hasLogin()) {
            $this->fail('请先登录', 403);
        }

        $hash   = LocalAvatar_Plugin::hash($user->mail);
        $path   = LocalAvatar_Plugin::avatarDir() . '/' . $hash . '.png';
        $do     = isset($_POST['do']) ? (string)$_POST['do'] : 'upload';

        if ('delete' === $do) {
            if (is_file($path)) {
                @unlink($path);
            }
            $this->ok('已恢复默认', LocalAvatar_Plugin::avatarUrl($user->mail));
        }

        if (empty($_FILES['avatar']) || !is_array($_FILES['avatar'])) {
            $this->fail('没有收到文件');
        }

        $file = $_FILES['avatar'];
        if (!empty($file['error'])) {
            $this->fail('上传失败，错误码 ' . (int)$file['error']);
        }
        if (!is_uploaded_file($file['tmp_name'])) {
            $this->fail('上传来源不合法');
        }

        $maxKb = (int)LocalAvatar_Plugin::opt('maxSize', 2048);
        if ($file['size'] <= 0 || $file['size'] > $maxKb * 1024) {
            $this->fail('文件不能超过 ' . $maxKb . 'KB');
        }

        $info = @getimagesize($file['tmp_name']);
        if (!$info) {
            $this->fail('这不是有效的图片文件');
        }
        $allow = array(IMAGETYPE_PNG, IMAGETYPE_JPEG, IMAGETYPE_GIF, IMAGETYPE_WEBP);
        if (!in_array($info[2], $allow, true)) {
            $this->fail('只支持 PNG / JPG / GIF / WEBP');
        }
        if ($info[0] < 16 || $info[1] < 16) {
            $this->fail('图片太小了，至少 16×16');
        }
        if ($info[0] > 8000 || $info[1] > 8000) {
            $this->fail('图片尺寸过大');
        }

        if (!function_exists('imagecreatetruecolor')) {
            $this->fail('服务器没有 GD 扩展，无法处理图片');
        }

        $src = @imagecreatefromstring(file_get_contents($file['tmp_name']));
        if (!$src) {
            $this->fail('图片解析失败，请换一张');
        }

        $target = (int)LocalAvatar_Plugin::opt('targetSize', 256);
        $target = max(64, min(1024, $target));

        $w = imagesx($src);
        $h = imagesy($src);
        $side = min($w, $h);
        $sx = (int)(($w - $side) / 2);
        $sy = (int)(($h - $side) / 2);

        $dst = imagecreatetruecolor($target, $target);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        $transparent = imagecolorallocatealpha($dst, 0, 0, 0, 127);
        imagefilledrectangle($dst, 0, 0, $target, $target, $transparent);
        imagecopyresampled($dst, $src, 0, 0, $sx, $sy, $target, $target, $side, $side);

        $dir = LocalAvatar_Plugin::avatarDir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            imagedestroy($src);
            imagedestroy($dst);
            $this->fail('头像目录不可写：' . $dir);
        }

        $tmp = $path . '.tmp';
        $saved = imagepng($dst, $tmp, 6);
        imagedestroy($src);
        imagedestroy($dst);

        if (!$saved || !@rename($tmp, $path)) {
            @unlink($tmp);
            $this->fail('保存失败，检查 usr/uploads/avatar 权限');
        }
        @chmod($path, 0644);

        $this->ok('已保存', LocalAvatar_Plugin::avatarUrl($user->mail));
    }

    private $reply;

    private function ok($msg, $url)
    {
        $this->reply = array('ok' => true, 'msg' => $msg, 'url' => $url);
        $this->send(200);
    }

    private function fail($msg, $code = 400)
    {
        $this->reply = array('ok' => false, 'msg' => $msg);
        $this->send($code);
    }

    private function send($code)
    {
        /** 丢掉之前可能产生的任何输出（PHP 警告、notice），保证返回的是纯 JSON */
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        if (!headers_sent()) {
            http_response_code($code);
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: no-store');
        }
        echo json_encode($this->reply, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}
