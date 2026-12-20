<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/**
 * 自托管头像：上传到自己的服务器，由本站直接输出图片，不请求 Gravatar 等任何外部头像服务。
 *
 * @package LocalAvatar
 * @author Doubao
 * @version 1.0.0
 * @link https://typecho.org
 */
class LocalAvatar_Plugin implements Typecho_Plugin_Interface
{
    /**
     * 激活插件
     */
    public static function activate()
    {
        Helper::addAction('localavatar', 'LocalAvatar_Action');

        /** 接管内核所有头像地址；beforeRender 在主题模板输出前触发 */
        Typecho_Plugin::factory('Widget_Archive')->beforeRender = array('LocalAvatar_Plugin', 'beforeRender');
        Typecho_Plugin::factory('admin/profile.php')->bottom = array('LocalAvatar_Plugin', 'profileBottom');

        $dir = self::avatarDir();
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) {
            throw new Typecho_Plugin_Exception(_t('无法创建头像目录：%s', $dir));
        }
        if (!is_writable($dir)) {
            throw new Typecho_Plugin_Exception(_t('头像目录不可写：%s', $dir));
        }
        self::writeRuntime(array('fallback' => 'identicon', 'size' => 256));
        self::ensureDefaultConfig();

        return _t('已启用。请到「控制台 - 个人设置」页上传头像。');
    }

    /**
     * 禁用插件
     */
    public static function deactivate()
    {
        Helper::removeAction('localavatar');
    }

    /**
     * 插件配置
     */
    public static function config(Typecho_Widget_Helper_Form $form)
    {
        $size = new Typecho_Widget_Helper_Form_Element_Text(
            'maxSize', null, '2048',
            _t('单张图片上限（KB）'),
            _t('超过这个大小的文件会被拒绝，默认 2048')
        );
        $form->addInput($size->addRule('isInteger', _t('请填写整数')));

        $target = new Typecho_Widget_Helper_Form_Element_Text(
            'targetSize', null, '256',
            _t('保存尺寸（像素）'),
            _t('头像会被裁剪成正方形并缩放到这个边长，默认 256，建议 128 - 512')
        );
        $form->addInput($target->addRule('isInteger', _t('请填写整数')));

        $fallback = new Typecho_Widget_Helper_Form_Element_Radio(
            'fallback',
            array(
                'identicon' => _t('本地生成图案（不联网）'),
                'gravatar'  => _t('跳转到 Gravatar（会访问外部）')
            ),
            'identicon',
            _t('用户还没上传头像时'),
            _t('选「本地生成图案」则全站完全不请求外部头像服务')
        );
        $form->addInput($fallback);
    }

    /**
     * 保存配置后，把运行参数写给 avatar.php（它不启动 Typecho，读这个文件就够了）
     */
    public static function configHandle($settings = null, $isInit = true)
    {
        $fallback = is_array($settings) && !empty($settings['fallback'])
            ? $settings['fallback']
            : self::opt('fallback', 'identicon');
        $size = is_array($settings) && !empty($settings['targetSize'])
            ? (int)$settings['targetSize']
            : (int)self::opt('targetSize', 256);

        self::writeRuntime(array(
            'fallback' => $fallback ? $fallback : 'identicon',
            'size'     => $size > 0 ? $size : 256
        ));

        /** 定义了 configHandle 后 Typecho 不再自己保存，需要插件自己写回 options 表 */
        if (is_array($settings) && !empty($settings)) {
            if (class_exists('Widget_Plugins_Edit')) {
                Widget_Plugins_Edit::configPlugin('LocalAvatar', $settings);
            }
        }

        return true;
    }

    /**
     * 保存前校验
     */
    public static function configCheck($settings = null)
    {
        if (is_array($settings) && isset($settings['targetSize'])) {
            $n = (int)$settings['targetSize'];
            if ($n < 64 || $n > 1024) {
                return _t('保存尺寸请填 64 - 1024 之间的整数');
            }
        }
        return null;
    }

    /**
     * 安全读取插件配置（未保存过配置时用默认值，不抛异常）
     */
    public static function opt($key, $default = null)
    {
        try {
            $config = Helper::options()->plugin('LocalAvatar');
            if ($config && isset($config->$key) && '' !== (string)$config->$key) {
                return $config->$key;
            }
        } catch (Exception $e) {
        } catch (Throwable $e) {
        }
        return $default;
    }

    /**
     * 启用时写入默认配置，避免「配置信息没有找到」
     */
    private static function ensureDefaultConfig()
    {
        try {
            $db   = Typecho_Db::get();
            $name = 'plugin:LocalAvatar';
            $row  = $db->fetchRow($db->select()->from('table.options')->where('name = ?', $name));
            if (!$row) {
                $db->query($db->insert('table.options')->rows(array(
                    'name'  => $name,
                    'user'  => 0,
                    'value' => serialize(array(
                        'maxSize'    => '2048',
                        'targetSize' => '256',
                        'fallback'   => 'identicon'
                    ))
                )));
            }
        } catch (Exception $e) {
        } catch (Throwable $e) {
        }
    }

    public static function personalConfig(Typecho_Widget_Helper_Form $form)
    {}

    /**
     * 主题渲染前接管头像地址常量
     */
    public static function beforeRender()
    {
        if (defined('__TYPECHO_GRAVATAR_PREFIX__')) {
            // 已经被 config.inc.php 之类定义过，不能重复定义，只能让用户自己删掉那行
            return;
        }
        define('__TYPECHO_GRAVATAR_PREFIX__', self::endpoint() . '?h=');
    }

    /**
     * 头像服务地址（不带 hash）
     */
    public static function endpoint()
    {
        $options = Helper::options();
        $root    = rtrim(str_replace('\\', '/', __TYPECHO_ROOT_DIR__), '/');
        $self    = rtrim(str_replace('\\', '/', dirname(__FILE__)), '/');
        $rel     = $self === $root ? '' : substr($self, strlen($root));
        return rtrim($options->siteUrl, '/') . $rel . '/avatar.php';
    }

    /**
     * 头像文件所在目录
     */
    public static function avatarDir()
    {
        return rtrim(str_replace('\\', '/', __TYPECHO_ROOT_DIR__), '/') . '/usr/uploads/avatar';
    }

    /**
     * 邮箱对应的 hash（与内核一致：小写去空格后 md5）
     */
    public static function hash($mail)
    {
        return md5(strtolower(trim((string)$mail)));
    }

    /**
     * 某个邮箱的头像地址，带版本号用于破缓存
     */
    public static function avatarUrl($mail)
    {
        $hash = self::hash($mail);
        $file = self::avatarDir() . '/' . $hash . '.png';
        $ver  = file_exists($file) ? filemtime($file) : 0;
        return self::endpoint() . '?h=' . $hash . '&v=' . $ver;
    }

    /**
     * 后台个人设置页的头像上传 UI
     */
    public static function profileBottom()
    {
        $user = Typecho_Widget::widget('Widget_User');
        if (!$user->hasLogin()) {
            return;
        }

        $options = Helper::options();
        $action  = rtrim($options->siteUrl, '/') . '/index.php/action/localavatar';
        $url     = self::avatarUrl($user->mail);
        $name    = htmlspecialchars($user->screenName, ENT_QUOTES, 'UTF-8');
        ?>
<style>
.la-box{display:inline-block;text-align:center}
.la-pic{display:block;width:120px;height:120px;border-radius:50%;object-fit:cover;cursor:pointer;
        border:2px solid #e6e8ea;background:#f6f7f8}
.la-pic:hover{border-color:#8bb4d8}
.la-tip{display:block;margin-top:6px;font-size:12px;color:#8b949e}
.la-del{display:inline-block;margin-top:4px;font-size:12px;color:#c0392b}
.la-msg{display:block;margin-top:4px;font-size:12px;color:#2e7d32}
</style>
<span class="la-box">
  <label>
    <img class="la-pic" id="la-pic" src="<?php echo $url; ?>" alt="<?php echo $name; ?>">
    <input type="file" id="la-file" accept="image/png,image/jpeg,image/gif,image/webp" hidden>
    <span class="la-tip">点击头像上传 / 更换</span>
  </label>
  <a href="javascript:;" class="la-del" id="la-del">恢复默认</a>
  <span class="la-msg" id="la-msg"></span>
</span>
<script>
(function () {
  var pic = document.getElementById('la-pic');
  var input = document.getElementById('la-file');
  var msg = document.getElementById('la-msg');
  var del = document.getElementById('la-del');
  var endpoint = <?php echo json_encode($action); ?>;

  function say(text, bad) {
    msg.textContent = text;
    msg.style.color = bad ? '#c0392b' : '#2e7d32';
  }

  input.addEventListener('change', function () {
    if (!input.files || !input.files[0]) return;
    var data = new FormData();
    data.append('avatar', input.files[0]);
    say('上传中…');
    fetch(endpoint, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok) { say(res.msg || '上传失败', true); return; }
        pic.src = res.url;
        say('已保存');
        input.value = '';
      })
      .catch(function () { say('上传失败，检查网络或目录权限', true); });
  });

  del.addEventListener('click', function () {
    var data = new FormData();
    data.append('do', 'delete');
    fetch(endpoint, { method: 'POST', body: data, credentials: 'same-origin' })
      .then(function (r) { return r.json(); })
      .then(function (res) {
        if (!res.ok) { say(res.msg || '操作失败', true); return; }
        pic.src = res.url;
        say('已恢复默认');
      });
  });
})();
</script>
        <?php
    }

    /**
     * 写运行参数，供 avatar.php 读取
     */
    private static function writeRuntime(array $data)
    {
        $dir = self::avatarDir();
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        @file_put_contents($dir . '/.config.json', json_encode($data));
    }
}
