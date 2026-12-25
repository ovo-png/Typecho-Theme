<?php
if (!defined('__TYPECHO_ROOT_DIR__')) exit;

/* 后台设置 */
function themeConfig($form) {
	//header部分
    $logoTxt = new Typecho_Widget_Helper_Form_Element_Text('logoTxt', NULL, NULL, _t('首页字1'), _t('不写不加载'));
	$logoTxt2 = new Typecho_Widget_Helper_Form_Element_Text('logoTxt2', NULL, NULL, _t('首页字2'), _t('不写不加载'));
	$form->addInput($logoTxt);
	$form->addInput($logoTxt2);

	$bannerimg = new Typecho_Widget_Helper_Form_Element_Text('bannerimg', NULL, NULL, _t('首页图片'), _t('图片链接，不写会加载默认图'));
    $form->addInput($bannerimg);
    
	$site_bw = new Typecho_Widget_Helper_Form_Element_Radio('site_bw',
        array('able'=>_t('开启'),'disable'=>_t('关闭')),
        'disable',
        _t("黑白模式"),
        _t("开启后呈现为黑白模式")
        );
    $form->addInput($site_bw);

	
	//侧边栏
	$sidebarlr = new Typecho_Widget_Helper_Form_Element_Radio('sidebarlr',
        array('left_side' => _t('左边栏'),
            'right_side' => _t('右边栏'),
			'single' => _t('无边栏'),
        ),
        'right_side', _t('非首页侧边栏设置'), _t('默认右边栏'));
        
        
    $form->addInput($sidebarlr);
	
    $sidebarBlock = new Typecho_Widget_Helper_Form_Element_Checkbox('sidebarBlock', 
    array('ShowAuthor' => _t('作者简介'),
    'ShowSearch' => _t('搜索框'),
    'ShowRecent' => _t('最新文章'),
	'ShowCategory' => _t('分类目录')),
    array('ShowAuthor', 'ShowSearch', 'ShowRecent', 'ShowCategory'), _t('侧边栏显示'));    
    $form->addInput($sidebarBlock->multiMode());
	
	$authordesc = new Typecho_Widget_Helper_Form_Element_Text('authordesc', null, NULL, _t('作者简介'), _t('侧边栏的作者简介,背景图片请自行替换images文件夹中about.jpg和author.jpg'));
	$form->addInput($authordesc);
	
	$ad_sidebar = new Typecho_Widget_Helper_Form_Element_Text('ad_sidebar', NULL, NULL, _t('侧边栏广告'), _t('自定义广告代码，支持html'));
    $form->addInput($ad_sidebar);

	$authorMail = new Typecho_Widget_Helper_Form_Element_Text('authorMail', NULL, NULL, _t('博主邮箱（本地头像用）'), _t('填博主的邮箱，主题会去 usr/uploads/avatar/ 里找 md5(邮箱).png 作为侧栏头像；留空则自动取第一个管理员'));
	$form->addInput($authorMail);

	$gravatarEnable = new Typecho_Widget_Helper_Form_Element_Radio('gravatarEnable',
        array('on' => _t('启用'), 'off' => _t('关闭')),
        'off',
        _t('评论头像使用 Gravatar'),
        _t('关闭（默认）：有本地头像就用本地头像，没有就显示默认头像，全程不请求 gravatar.com；启用：没有本地头像时回落到 Gravatar（其默认图换成本站默认头像）')
        );
    $form->addInput($gravatarEnable);

	$musicEnable = new Typecho_Widget_Helper_Form_Element_Radio('musicEnable',
        array('on' => _t('打开'), 'off' => _t('关闭')),
        'on',
        _t('显示侧栏音乐播放器'),
        _t('默认打开。独立成一张卡片，文件夹里扫到音频才显示')
        );
    $form->addInput($musicEnable);

	$musicCover = new Typecho_Widget_Helper_Form_Element_Text('musicCover', NULL, NULL, _t('播放器圆形封面'), _t('填图片地址，会显示成唱片一样的圆形封面，播放时慢慢旋转；留空则用博主的本地头像（侧栏作者头像那张）当封面，头像没有就用默认头像，同样会转'));
	$form->addInput($musicCover);

	$musicFolder = new Typecho_Widget_Helper_Form_Element_Text('musicFolder', NULL, NULL, _t('音乐文件夹'), _t('填相对站点根目录的文件夹，例如 usr/uploads/music，程序会扫描里面的 mp3 / m4a / aac / ogg / wav / flac。也可以直接一行一个音频文件地址（最多 50 首）。留空则不显示播放器'));
	$form->addInput($musicFolder);

	$sponsorEnable = new Typecho_Widget_Helper_Form_Element_Radio('sponsorEnable',
        array('on' => _t('打开'), 'off' => _t('关闭')),
        'on',
        _t('显示侧栏赞助码'),
        _t('默认打开。打开时，只要填了下面的赞助码图片就会显示；关闭后就算填了图片也不显示')
        );
    $form->addInput($sponsorEnable);

	$sponsorQr = new Typecho_Widget_Helper_Form_Element_Text('sponsorQr', NULL, NULL, _t('侧栏赞助码图片'), _t('填图片地址，侧栏底部就会出现“赞助”卡片；留空则完全不显示。二维码建议先传到 后台 → 管理 → 附件，复制附件地址填在这里'));
	$form->addInput($sponsorQr);

	$sponsorTitle = new Typecho_Widget_Helper_Form_Element_Text('sponsorTitle', NULL, '请我喝咖啡', _t('赞助卡片标题'), _t('卡片顶部那行字，默认“请我喝咖啡”，可随意改'));
	$form->addInput($sponsorTitle);

	$sponsorTip = new Typecho_Widget_Helper_Form_Element_Text('sponsorTip', NULL, NULL, _t('赞助卡片说明'), _t('二维码下面那行小字，留空就不显示'));
	$form->addInput($sponsorTip);

	$deleteAdminUids = new Typecho_Widget_Helper_Form_Element_Text('deleteAdminUids', NULL, '1', _t('可删除他人评论的 uid'), _t('只填数字，多个用英文逗号隔开。默认 1（首个管理员）。这些 uid 能删除任意评论；其他人只能删自己发的评论，游客评论谁也删不了。填 0 = 关闭，任何人都只能删自己的。注意：这里不看用户组，所以既使用户组是 administrator 也不会获得删除他人的权限'));
	$form->addInput($deleteAdminUids);
	

}



/**
 * 解析内容以实现附件加速
 * @access public
 * @param string $content 文章正文
 * @param Widget_Abstract_Contents $obj
 */
function parseContent($obj) {
    $options = Typecho_Widget::widget('Widget_Options');
    if (!empty($options->src_add) && !empty($options->cdn_add)) {
        $obj->content = str_ireplace($options->src_add, $options->cdn_add, $obj->content);
    }
    echo trim($obj->content);
}


/*文章阅读次数统计*/
function get_post_view($archive) {
    $cid = $archive->cid;
    $db = Typecho_Db::get();
    $prefix = $db->getPrefix();
    if (!array_key_exists('views', $db->fetchRow($db->select()->from('table.contents')))) {
        $db->query('ALTER TABLE `' . $prefix . 'contents` ADD `views` INT(10) DEFAULT 0;');
        echo 0;
        return;
    }
    $row = $db->fetchRow($db->select('views')->from('table.contents')->where('cid = ?', $cid));
    if ($archive->is('single')) {
        $views = Typecho_Cookie::get('extend_contents_views');
        if (empty($views)) {
            $views = array();
        } else {
            $views = explode(',', $views);
        }
        if (!in_array($cid, $views)) {
            $db->query($db->update('table.contents')->rows(array('views' => (int)$row['views'] + 1))->where('cid = ?', $cid));
            array_push($views, $cid);
            $views = implode(',', $views);
            Typecho_Cookie::set('extend_contents_views', $views); //记录查看cookie
            
        }
    }
    echo $row['views'];
}


/*Typecho 24小时发布文章数量*/
function get_recent_posts_number($days = 1,$display = true)
{
$db = Typecho_Db::get();
$today = time() + 3600 * 8;
$daysago = $today - ($days * 24 * 60 * 60);
$total_posts = $db->fetchObject($db->select(array('COUNT(cid)' => 'num'))
->from('table.contents')
->orWhere('created < ? AND created > ?', $today,$daysago)
->where('type = ? AND status = ? AND password IS NULL', 'post', 'publish'))->num;
if($display) {
echo $total_posts;
} else {
return $total_posts;
}
}

//随机文章
function theme_random_posts(){
$defaults = array(
'number' => 6,
'before' => '',
'after' => '',
'xformat' => '<a class="list-group-item visible-lg" title="{title}" href="{permalink}" rel="bookmark"><i class="fa  fa-book"></i> {title}</a> 
	<a class="list-group-item visible-md" title="{title}" href="{permalink}" rel="bookmark"><i class="fa  fa-book"></i> {title}</a>'
);
$db = Typecho_Db::get();
 
$sql = $db->select()->from('table.contents')
->where('status = ?','publish')
->where('type = ?', 'post')
->where('created <= unix_timestamp(now())', 'post') //添加这一句避免未达到时间的文章提前曝光
->limit($defaults['number'])
->order('RAND()');
 
$result = $db->fetchAll($sql);
echo $defaults['before'];
foreach($result as $val){
$val = Typecho_Widget::widget('Widget_Abstract_Contents')->filter($val);
echo str_replace(array('{permalink}', '{title}'),array($val['permalink'], $val['title']), $defaults['xformat']);
}
echo $defaults['after'];
}


/* ================= 本地头像（LocalAvatar 插件） ================= */

/**
 * 取本地头像文件的 URL；没有就返回空字符串
 */
function kratosLocalAvatarUrl($mail)
{
    $mail = trim((string) $mail);

    if ('' === $mail || !class_exists('LocalAvatar_Plugin')) {
        return '';
    }

    try {
        $dir = method_exists('LocalAvatar_Plugin', 'avatarDir')
            ? (string) LocalAvatar_Plugin::avatarDir()
            : __TYPECHO_ROOT_DIR__ . '/usr/uploads/avatar';
    } catch (\Throwable $e) {
        return '';
    }

    if ('' === $dir) {
        return '';
    }

    /* 插件算 hash 时可能用原样邮箱、也可能用小写，两种都试一遍 */
    $hashes = array();

    foreach (array_unique(array($mail, strtolower($mail))) as $one) {
        if (method_exists('LocalAvatar_Plugin', 'hash')) {
            try {
                $hashes[] = (string) LocalAvatar_Plugin::hash($one);
            } catch (\Throwable $e) {
            }
        }

        $hashes[] = md5($one);
    }

    $hashes = array_values(array_unique(array_filter($hashes, 'strlen')));

    $root  = rtrim(str_replace('\\', '/', (string) __TYPECHO_ROOT_DIR__), '/');
    $bases = array(rtrim(str_replace('\\', '/', $dir), '/'));

    if (0 !== strpos($bases[0], '/')) {
        $bases[] = $root . '/' . ltrim($bases[0], '/');
    }

    $file = '';

    foreach ($hashes as $hash) {
        foreach ($bases as $base) {
            $candidate = $base . '/' . $hash . '.png';

            if (is_file($candidate)) {
                $file = $candidate;
                break 2;
            }
        }
    }

    if ('' === $file) {
        return '';
    }

    $site = rtrim((string)\Helper::options()->siteUrl, '/');

    if (0 === strpos($file, $root . '/')) {
        return $site . '/' . ltrim(substr($file, strlen($root)), '/') . '?v=' . filemtime($file);
    }

    /* 头像目录不在站点根目录下（极少见），退回插件自己给的地址 */
    if (method_exists('LocalAvatar_Plugin', 'avatarUrl')) {
        try {
            $url = (string) LocalAvatar_Plugin::avatarUrl($mail);

            if ('' !== $url) {
                return $url;
            }
        } catch (\Throwable $e) {
        }
    }

    return '';
}

/**
 * 输出一个头像 <img>：本地头像 → Gravatar → Gravatar 默认图
 */
function kratosAvatar($mail, $size = 50, $class = 'avatar avatar-50 photo')
{
    $size  = max(16, min(512, (int) $size));
    $clean = strtolower(trim((string) $mail));
    $url   = kratosLocalAvatarUrl($clean);

    if ('' === $url) {
        /* 默认不碰 gravatar.com：没有本地头像就显示默认头像 */
        if ('on' === (string)\Helper::options()->gravatarEnable) {
            $rating = (string)\Helper::options()->commentsAvatarRating;
            $rating = in_array($rating, array('G', 'PG', 'R', 'X'), true) ? $rating : 'G';
            $url    = 'https://secure.gravatar.com/avatar/'
                . md5('' === $clean ? 'anonymous@localhost' : $clean)
                . '?s=' . $size . '&r=' . $rating
                . '&d=' . rawurlencode(kratosDefaultAvatarUrl());
        } else {
            $url = kratosDefaultAvatarUrl();
        }
    }

    return '<img alt="" src="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"'
        . ' class="' . htmlspecialchars($class, ENT_QUOTES, 'UTF-8') . '"'
        . ' height="' . $size . '" width="' . $size . '">';
}

/**
 * 博主邮箱：优先主题设置里的 authorMail，否则取第一个管理员
 */
function kratosOwnerMail()
{
    static $mail = null;

    if (null !== $mail) {
        return $mail;
    }

    $mail = '';

    try {
        $options = \Helper::options();

        if (!empty($options->authorMail)) {
            $mail = strtolower(trim((string) $options->authorMail));
        }

        if ('' === $mail) {
            $db   = \Typecho\Db::get();
            /* group 是 MySQL 保留字，不写进 where，取出来在 PHP 里判断 */
            $rows = $db->fetchAll($db->select('mail', 'group')->from('table.users'));

            foreach ($rows as $row) {
                if (isset($row['group']) && 'administrator' === $row['group'] && !empty($row['mail'])) {
                    $mail = strtolower(trim((string) $row['mail']));
                    break;
                }
            }

            if ('' === $mail && !empty($rows[0]['mail'])) {
                $mail = strtolower(trim((string) $rows[0]['mail']));
            }
        }
    } catch (\Throwable $e) {
        $mail = '';
    }

    return $mail;
}

/**
 * 侧栏作者头像：本地头像优先，没有就显示默认头像
 * （想恢复成主题自带的 images/author.jpg 作兜底，把最后一行换成
 *   return \Helper::options()->themeUrl('images/author.jpg'); 即可）
 */
function kratosOwnerAvatar()
{
    $url = kratosLocalAvatarUrl(kratosOwnerMail());

    if ('' !== $url) {
        return $url;
    }

    return \Helper::options()->themeUrl('images/author.jpg');
}


/**
 * 默认头像：优先插件目录里的 default.png，否则用主题自带灰色剪影
 */
function kratosDefaultAvatarUrl()
{
    static $url = null;

    if (null !== $url) {
        return $url;
    }

    $url = '';

    if (class_exists('LocalAvatar_Plugin') && method_exists('LocalAvatar_Plugin', 'avatarDir')) {
        try {
            $dir   = rtrim(str_replace('\\', '/', (string) LocalAvatar_Plugin::avatarDir()), '/');
            $root  = rtrim(str_replace('\\', '/', (string) __TYPECHO_ROOT_DIR__), '/');
            $bases = array($dir);

            if (0 !== strpos($dir, '/')) {
                $bases[] = $root . '/' . ltrim($dir, '/');
            }

            foreach ($bases as $base) {
                $file = $base . '/default.png';

                if (is_file($file) && 0 === strpos($file, $root . '/')) {
                    $url = rtrim((string)\Helper::options()->siteUrl, '/')
                        . '/' . ltrim(substr($file, strlen($root)), '/')
                        . '?v=' . filemtime($file);
                    break;
                }
            }
        } catch (\Throwable $e) {
        }
    }

    if ('' === $url) {
        $url = \Helper::options()->themeUrl('images/avatar.png');
    }

    return $url;
}

/**
 * 顶栏账号头像：已登录用本人的本地头像，未登录（或没传过）用默认头像
 */
function kratosAccountAvatarUrl()
{
    $url  = '';
    $user = \Widget\User::alloc();

    if ($user->hasLogin()) {
        $url = kratosLocalAvatarUrl($user->mail);
    }

    return '' === $url ? kratosDefaultAvatarUrl() : $url;
}


/* ================= 前台：删除自己的评论 / 文章点赞 ================= */

/**
 * 当前访客能不能删这条评论：本人 或 管理员
 */
/**
 * 能删除任意评论的 uid 白名单（主题设置 deleteAdminUids）
 * 只看这个名单，不看用户组，避免注册用户组是 administrator 时互相删评论
 */
function kratosDeleteAdminUids()
{
    static $uids = null;

    if (null !== $uids) {
        return $uids;
    }

    $raw  = trim((string) \Helper::options()->deleteAdminUids);
    $uids = array();

    /* 没配过：默认只放行首个管理员 */
    if ('' === $raw) {
        return $uids = array(1);
    }

    /* 填 0：关闭，谁都不能删别人的 */
    if ('0' === $raw) {
        return $uids = array();
    }

    foreach (preg_split('/[,\s]+/', $raw) as $one) {
        $one = (int) $one;

        if ($one > 0) {
            $uids[] = $one;
        }
    }

    return $uids;
}

function kratosCanDeleteComment($authorId)
{
    $user = \Widget\User::alloc();

    if (!$user->hasLogin()) {
        return false;
    }

    $uid = (int) $user->uid;

    /* 自己发的评论：作者 uid 必须大于 0，游客评论（authorId=0）谁也不能认领 */
    if ((int) $authorId > 0 && (int) $authorId === $uid) {
        return true;
    }

    /* 删别人的，只认白名单 uid */
    return in_array($uid, kratosDeleteAdminUids(), true);
}

/**
 * 当前页面地址（去掉查询串）
 */
function kratosCurrentPath()
{
    $uri = isset($_SERVER['REQUEST_URI']) ? (string) $_SERVER['REQUEST_URI'] : '/';
    $pos = strpos($uri, '?');

    return false === $pos ? $uri : substr($uri, 0, $pos);
}

/**
 * 操作完跳回原页，带一个状态给模板显示
 */
function kratosBackUrl($state = '')
{
    $query = array();

    if ('' !== $state) {
        $query[] = 'kratos_msg=' . rawurlencode($state);
    }

    if (!empty($_GET['commentPage'])) {
        $query[] = 'commentPage=' . (int) $_GET['commentPage'];
    }

    return kratosCurrentPath() . ($query ? '?' . implode('&', $query) : '');
}

function kratosRedirect($url)
{
    if (!headers_sent()) {
        header('Location: ' . $url, true, 302);
    } else {
        echo '<meta http-equiv="refresh" content="0;url='
            . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '">';
    }

    exit;
}

/**
 * 删除链接：令牌绑定 coid + 当前 uid，换个人拿这条链接也用不了
 */
function kratosCommentDeleteUrl($coid)
{
    $coid  = (int) $coid;
    $user  = \Widget\User::alloc();
    $uid   = (int) $user->uid;
    $token = md5((string) \Helper::options()->secret . '|delcomment|' . $coid . '|' . $uid);
    $extra = !empty($_GET['commentPage']) ? '&commentPage=' . (int) $_GET['commentPage'] : '';

    return kratosCurrentPath() . '?delcomment=' . $coid . '&_=' . $token . $extra;
}

/**
 * 处理删除请求（在 themeInit 里调用，此时还没输出任何内容）
 */
function kratosHandleCommentDelete()
{
    if (empty($_GET['delcomment'])) {
        return;
    }

    $coid  = (int) $_GET['delcomment'];
    $token = isset($_GET['_']) ? (string) $_GET['_'] : '';
    $user  = \Widget\User::alloc();

    if ($coid <= 0 || !$user->hasLogin()) {
        kratosRedirect(kratosBackUrl('deldenied'));
    }

    $expect = md5((string) \Helper::options()->secret . '|delcomment|' . $coid . '|' . (int) $user->uid);

    if (!hash_equals($expect, $token)) {
        kratosRedirect(kratosBackUrl('deldenied'));
    }

    try {
        $db  = \Typecho\Db::get();
        $row = $db->fetchRow($db->select('coid', 'cid', 'authorId')
            ->from('table.comments')->where('coid = ?', $coid));
    } catch (\Throwable $e) {
        $row = null;
    }

    if (!$row) {
        kratosRedirect(kratosBackUrl('delfail'));
    }

    if (!kratosCanDeleteComment($row['authorId'])) {
        kratosRedirect(kratosBackUrl('deldenied'));
    }

    try {
        /* 连带所有层级的子回复一起删 */
        $ids   = array($coid);
        $queue = array($coid);

        while ($queue) {
            $parent   = array_shift($queue);
            $children = $db->fetchAll($db->select('coid')
                ->from('table.comments')->where('parent = ?', $parent));

            foreach ($children as $child) {
                $childId = (int) $child['coid'];

                if (!in_array($childId, $ids, true)) {
                    $ids[]   = $childId;
                    $queue[] = $childId;
                }
            }
        }

        foreach ($ids as $id) {
            $db->query($db->delete('table.comments')->where('coid = ?', $id));
        }

        /* 重算这篇文章的评论数 */
        $cid = (int) $row['cid'];
        $num = $db->fetchObject($db->select(array('COUNT(coid)' => 'num'))
            ->from('table.comments')->where('status = ? AND cid = ?', 'approved', $cid))->num;

        $db->query($db->update('table.contents')
            ->rows(array('commentsNum' => (int) $num))->where('cid = ?', $cid));
    } catch (\Throwable $e) {
        kratosRedirect(kratosBackUrl('delfail'));
    }

    kratosRedirect(kratosBackUrl('deleted'));
}

/* ---------------- 文章点赞：只存一个数字，改一个值 ---------------- */

/**
 * 当前身份，用来分 cookie：
 *   登录用户  u{uid}
 *   游客      g{vid}（vid 是首次访问发的随机 cookie，一个浏览器固定）
 */
function kratosLikeIdentity()
{
    static $identity = null;

    if (null !== $identity) {
        return $identity;
    }

    $user = \Widget\User::alloc();

    if ($user->hasLogin()) {
        return $identity = 'u' . (int) $user->uid;
    }

    $vid = isset($_COOKIE['kratos_vid']) ? (string) $_COOKIE['kratos_vid'] : '';

    if (!preg_match('/^[a-f0-9]{32}$/', $vid)) {
        $vid = md5(uniqid((string) mt_rand(), true));

        if (!headers_sent()) {
            setcookie('kratos_vid', $vid, time() + 31536000, '/');
        }

        $_COOKIE['kratos_vid'] = $vid;
    }

    return $identity = 'g' . substr($vid, 0, 16);
}

/**
 * 这个账号点过哪些文章（cookie 名带身份，所以换账号就是另一份）
 */
function kratosLikedIds()
{
    $name = 'kratos_liked_' . kratosLikeIdentity();
    $raw  = isset($_COOKIE[$name]) ? (string) $_COOKIE[$name] : '';

    return array_values(array_filter(array_map('intval', explode(',', $raw))));
}

function kratosSaveLikedCookie(array $ids)
{
    $name = 'kratos_liked_' . kratosLikeIdentity();
    $ids  = array_values(array_unique(array_map('intval', $ids)));
    $val  = implode(',', $ids);

    if (!headers_sent()) {
        setcookie($name, $val, $ids ? time() + 31536000 : time() - 3600, '/');
    }

    $_COOKIE[$name] = $val;
}

/**
 * 当前这个账号有没有给这篇点过赞
 */
function kratosUserLiked($cid)
{
    $cid = (int) $cid;

    return $cid > 0 && in_array($cid, kratosLikedIds(), true);
}

/**
 * 赞数存哪：contents.likes 优先，没这列就自动加，加不了退回 fields
 */
function kratosLikesStore()
{
    static $store = null;

    if (null !== $store) {
        return $store;
    }

    try {
        $db = \Typecho\Db::get();
        $db->fetchRow($db->select('likes')->from('table.contents')->limit(1));

        return $store = 'contents';
    } catch (\Throwable $e) {
        try {
            $db     = \Typecho\Db::get();
            $prefix = $db->getPrefix();
            $db->query('ALTER TABLE `' . $prefix . "contents` ADD `likes` INT(10) NOT NULL DEFAULT 0");

            return $store = 'contents';
        } catch (\Throwable $e2) {
            return $store = 'fields';
        }
    }
}

/**
 * 读这一个数字
 */
function kratosPostLikes($cid)
{
    $cid = (int) $cid;

    if ($cid <= 0) {
        return 0;
    }

    try {
        $db    = \Typecho\Db::get();
        $store = kratosLikesStore();

        if ('contents' === $store) {
            $row = $db->fetchRow($db->select('likes')->from('table.contents')->where('cid = ?', $cid));

            return $row ? max(0, (int) $row['likes']) : 0;
        }

        $row = $db->fetchRow($db->select('int_value')->from('table.fields')
            ->where('cid = ?', $cid)->where('name = ?', 'likes'));

        return $row ? max(0, (int) $row['int_value']) : 0;
    } catch (\Throwable $e) {
        return 0;
    }
}

/**
 * 加一 / 减一，就是改这一个值（原子 UPDATE，减不到负数，MySQL / SQLite 都能跑）
 */
function kratosBumpLikes($cid, $delta)
{
    $cid   = (int) $cid;
    $delta = $delta >= 0 ? 1 : -1;

    try {
        $db    = \Typecho\Db::get();
        $store = kratosLikesStore();

        if ('contents' === $store) {
            $sql = $delta > 0
                ? 'UPDATE `%scontents` SET `likes` = `likes` + 1 WHERE `cid` = %d'
                : 'UPDATE `%scontents` SET `likes` = CASE WHEN `likes` > 0 THEN `likes` - 1 ELSE 0 END WHERE `cid` = %d';

            $db->query(sprintf($sql, $db->getPrefix(), $cid));

            return;
        }

        $now = $delta > 0
            ? '`int_value` = `int_value` + 1'
            : '`int_value` = CASE WHEN `int_value` > 0 THEN `int_value` - 1 ELSE 0 END';

        $exists = $db->fetchRow($db->select('cid')->from('table.fields')
            ->where('cid = ?', $cid)->where('name = ?', 'likes'));

        if ($exists) {
            $db->query('UPDATE `' . $db->getPrefix() . 'fields` SET ' . $now
                . ' WHERE `cid` = ' . $cid . " AND `name` = 'likes'");
        } elseif ($delta > 0) {
            $db->query($db->insert('table.fields')->rows(array(
                'cid'         => $cid,
                'name'        => 'likes',
                'type'        => 'int',
                'str_value'   => '1',
                'int_value'   => 1,
                'float_value' => 0
            )));
        }
    } catch (\Throwable $e) {
    }
}

/**
 * 点赞 / 取消：先看这个账号点没点过，再决定 +1 还是 -1
 */
function kratosLikeDo($cid, $unlike = false)
{
    $cid = (int) $cid;

    if ($cid <= 0) {
        return 0;
    }

    $ids = kratosLikedIds();
    $has = in_array($cid, $ids, true);

    if ($unlike) {
        if ($has) {
            kratosBumpLikes($cid, -1);
            kratosSaveLikedCookie(array_values(array_diff($ids, array($cid))));
        }
    } elseif (!$has) {
        kratosBumpLikes($cid, 1);
        kratosSaveLikedCookie(array_merge($ids, array($cid)));
    }

    return kratosPostLikes($cid);
}

/**
 * 点赞按钮（脚本只输出一次）
 */
function kratosLikeButton($archive)
{
    static $printed = false;

    $cid   = (int) $archive->cid;
    $likes = kratosPostLikes($cid);
    $liked = kratosUserLiked($cid);
    $token = md5((string) \Helper::options()->secret . '|like|' . $cid);
    $url   = (string) $archive->permalink;
    $url  .= (false === strpos($url, '?') ? '?' : '&') . 'kratos_like=' . $cid . '&_=' . $token;

    $html  = '<div class="kratos-like-wrap">';
    $html .= '<button type="button" class="kratos-like-btn' . ($liked ? ' is-liked' : '') . '"';
    $html .= ' data-cid="' . $cid . '"';
    $html .= ' data-url="' . htmlspecialchars($url, ENT_QUOTES, 'UTF-8') . '"';
    $html .= ' title="' . ($liked ? '取消点赞' : '点赞') . '" aria-label="' . ($liked ? '取消点赞' : '点赞') . '">';
    $html .= '<i class="fa ' . ($liked ? 'fa-thumbs-up' : 'fa-thumbs-o-up') . '" aria-hidden="true"></i>';
    $html .= '<em class="kratos-like-count">' . $likes . '</em>';
    $html .= '</button></div>';

    if (!$printed) {
        $printed = true;
        $html .= <<<'KRATOSJS'
<script>
(function () {
    var btns = document.querySelectorAll('.kratos-like-btn');
    if (!btns.length) return;

    Array.prototype.forEach.call(btns, function (btn) {
        var count = btn.querySelector('.kratos-like-count');

        btn.addEventListener('click', function () {
            if (btn.disabled) return;

            var unlike = btn.classList.contains('is-liked');

            btn.disabled = true;

            fetch(btn.getAttribute('data-url') + '&do=' + (unlike ? 'unlike' : 'like'), {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json'
                }
            }).then(function (res) {
                return res.json();
            }).then(function (data) {
                btn.disabled = false;
                if (!data || !data.ok) return;

                btn.classList.toggle('is-liked', !!data.liked);

                /* 空心 <-> 实心 */
                var icon = btn.querySelector('i.fa');
                if (icon) {
                    icon.className = data.liked ? 'fa fa-thumbs-up' : 'fa fa-thumbs-o-up';
                }

                btn.setAttribute('title', data.liked ? '取消点赞' : '点赞');
                count.textContent = data.likes;
            }).catch(function () {
                btn.disabled = false;
            });
        });
    });
})();
</script>
KRATOSJS;
    }

    return $html;
}

/**
 * 处理点赞请求
 */
function kratosHandleLike()
{
    if (empty($_GET['kratos_like'])) {
        return;
    }

    $cid    = (int) $_GET['kratos_like'];
    $token  = isset($_GET['_']) ? (string) $_GET['_'] : '';
    $unlike = isset($_GET['do']) && 'unlike' === (string) $_GET['do'];
    $ajax   = !empty($_SERVER['HTTP_X_REQUESTED_WITH'])
        || (isset($_SERVER['HTTP_ACCEPT']) && false !== strpos((string) $_SERVER['HTTP_ACCEPT'], 'application/json'));

    $expect = md5((string) \Helper::options()->secret . '|like|' . $cid);

    if ($cid <= 0 || !hash_equals($expect, $token)) {
        kratosLikeReply(false, $cid > 0 ? kratosPostLikes($cid) : 0, false, $cid, $ajax);
    }

    $likes = kratosLikeDo($cid, $unlike);

    kratosLikeReply(true, $likes, kratosUserLiked($cid), $cid, $ajax);
}

function kratosLikeReply($ok, $likes, $liked, $cid, $ajax)
{
    if ($ajax) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=UTF-8');
            header('Cache-Control: no-store');
        }

        echo json_encode(array(
            'ok'    => (bool) $ok,
            'likes' => (int) $likes,
            'liked' => (bool) $liked,
            'cid'   => (int) $cid
        ), JSON_UNESCAPED_UNICODE);

        exit;
    }

    kratosRedirect(kratosBackUrl($ok ? 'liked' : 'likefail'));
}

/* ---------------- 主题初始化 ---------------- */

/**
function themeInit($archive)
{
    kratosLikeIdentity();
    kratosHandleCommentDelete();
    kratosHandleLike();
}

/* ---------------- 侧栏音乐播放器 ---------------- */

/**
 * 可播放的音频扩展名
 */
function kratosMusicExt()
{
    return array('mp3', 'm4a', 'aac', 'ogg', 'oga', 'wav', 'flac', 'weba');
}

/**
 * 由文件名得到显示名：去扩展名，下划线中划线换空格
 */
function kratosMusicName($file)
{
    $name = preg_replace('/\.[a-z0-9]+$/i', '', (string) $file);
    $name = str_replace(array('_', '-'), ' ', $name);
    $name = trim(preg_replace('/\s+/', ' ', $name));

    return '' === $name ? (string) $file : $name;
}

/**
 * 读取音乐文件夹，返回 array(array('name'=>..., 'url'=>...))
 * 填多行地址时按文件列表处理；填站内目录时扫目录
 */
function kratosMusicFiles()
{
    static $list = null;

    if (null !== $list) {
        return $list;
    }

    $list = array();

    $raw = trim((string) \Helper::options()->musicFolder);

    if ('' === $raw) {
        return $list;
    }

    $ext  = kratosMusicExt();
    $expr = '/\.(' . implode('|', $ext) . ')$/i';
    $max  = 50;

    /* 情况一：直接给了音频文件地址（一行一个，或逗号分隔） */
    if (preg_match('/[\r\n,]/', $raw) || preg_match($expr, $raw)) {
        foreach (preg_split('/[\r\n,]+/', $raw) as $line) {
            $line = trim($line);

            if ('' === $line) {
                continue;
            }

            $list[] = array('name' => kratosMusicName($line), 'url' => $line);

            if (count($list) >= $max) {
                break;
            }
        }

        return $list;
    }

    /* 情况二：站内文件夹，扫目录 */
    $rel = preg_replace('#^https?://[^/]+#i', '', $raw);
    $rel = trim((string) $rel, '/');

    $roots = array(
        __TYPECHO_ROOT_DIR__ . '/' . $rel,
        __TYPECHO_ROOT_DIR__ . '/' . ltrim($raw, '/')
    );

    $dir = '';

    foreach ($roots as $one) {
        if ('' !== $one && @is_dir($one)) {
            $dir = rtrim($one, '/');
            break;
        }
    }

    if ('' === $dir) {
        return $list;
    }

    $files = @scandir($dir);

    if (!$files) {
        return $list;
    }

    $base = rtrim((string) \Helper::options()->siteUrl, '/') . '/' . $rel;

    foreach ($files as $file) {
        if ('.' === $file || '..' === $file) {
            continue;
        }

        if (!@is_file($dir . '/' . $file)) {
            continue;
        }

        if (!preg_match($expr, $file)) {
            continue;
        }

        $list[] = array(
            'name' => kratosMusicName($file),
            'url'  => $base . '/' . rawurlencode($file)
        );

        if (count($list) >= $max) {
            break;
        }
    }

    return $list;
}

/**
 * 侧栏音乐播放器（整块，含脚本）；没歌或关了就直接返回空
 */
function kratosMusicPlayer()
{
    if ('off' === \Helper::options()->musicEnable) {
        return '';
    }

    $list = kratosMusicFiles();

    if (!$list) {
        return '';
    }

    $json = json_encode($list, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $json = str_replace('</', '<\/', (string) $json);

    $html  = '<aside id="kratos_music" class="widget widget_kratos_music clearfix">';
    $html .= '<h4 class="widget-title">音乐</h4>';

    $cover = trim((string) \Helper::options()->musicCover);

    /* 没设封面就借博主的本地头像（没有本地头像则用默认头像） */
    if ('' === $cover) {
        $cover = kratosOwnerAvatar();
    }

    $html .= '<div class="kratos-music">';
    $html .= '<div class="kratos-music-cover">';

    if ('' !== $cover) {
        $html .= '<img src="' . htmlspecialchars($cover, ENT_QUOTES, 'UTF-8') . '" alt="">';
    } else {
        $html .= '<span class="kratos-music-cover-icon"><i class="fa fa-music" aria-hidden="true"></i></span>';
    }

    $html .= '</div>';

    $html .= '<p class="kratos-music-title">' . htmlspecialchars($list[0]['name'], ENT_QUOTES, 'UTF-8') . '</p>';
    $html .= '<div class="kratos-music-bar"><span class="kratos-music-fill"></span></div>';
    $html .= '<div class="kratos-music-ctrl">';
    $html .= '<button type="button" class="km-btn km-prev" aria-label="上一首"><i class="fa fa-step-backward" aria-hidden="true"></i></button>';
    $html .= '<button type="button" class="km-btn km-play" aria-label="播放"><i class="fa fa-play" aria-hidden="true"></i></button>';
    $html .= '<button type="button" class="km-btn km-next" aria-label="下一首"><i class="fa fa-step-forward" aria-hidden="true"></i></button>';
    $html .= '<span class="kratos-music-time">0:00</span>';
    $html .= '</div>';
    $html .= '<audio preload="none"></audio>';
    $html .= '</div>';
    $html .= '</aside>';
    $html .= '<script type="application/json" id="kratos-music-data">' . $json . '</script>';
    $html .= <<<'KRATOSMUSIC'
<script>
(function () {
    var box = document.getElementById('kratos_music');
    var data = document.getElementById('kratos-music-data');

    if (!box || !data) return;

    var list = [];

    try {
        list = JSON.parse(data.textContent || '[]');
    } catch (e) {
        return;
    }

    if (!list.length) return;

    var audio  = box.querySelector('audio');
    var title  = box.querySelector('.kratos-music-title');
    var bar    = box.querySelector('.kratos-music-bar');
    var fill   = box.querySelector('.kratos-music-fill');
    var playBt = box.querySelector('.km-play');
    var prevBt = box.querySelector('.km-prev');
    var nextBt = box.querySelector('.km-next');
    var time   = box.querySelector('.kratos-music-time');

    var index = 0;
    var saved = parseInt(localStorage.getItem('kratos_music_index'), 10);

    if (!isNaN(saved) && saved >= 0 && saved < list.length) {
        index = saved;
    }

    audio.volume = 0.7;

    function fmt(sec) {
        sec = Math.max(0, Math.floor(sec || 0));

        var m = Math.floor(sec / 60);
        var s = sec % 60;

        return m + ':' + (s < 10 ? '0' + s : s);
    }

    function load(i, autoplay) {
        index = (i + list.length) % list.length;

        try {
            localStorage.setItem('kratos_music_index', index);
        } catch (e) {}

        title.textContent = list[index].name;
        title.setAttribute('title', list[index].name);
        audio.src = list[index].url;

        fill.style.width = '0%';
        time.textContent = '0:00';

        if (autoplay) {
            audio.play().catch(function () {});
        }
    }

    function setPlaying(on) {
        playBt.innerHTML = '<i class="fa ' + (on ? 'fa-pause' : 'fa-play') + '" aria-hidden="true"></i>';
        box.classList.toggle('is-playing', !!on);
    }

    playBt.addEventListener('click', function () {
        if (audio.paused) {
            audio.play().catch(function () {});
        } else {
            audio.pause();
        }
    });

    prevBt.addEventListener('click', function () {
        load(index - 1, !audio.paused);
    });

    nextBt.addEventListener('click', function () {
        load(index + 1, true);
    });

    audio.addEventListener('play', function () { setPlaying(true); });
    audio.addEventListener('pause', function () { setPlaying(false); });
    audio.addEventListener('ended', function () { load(index + 1, true); });

    audio.addEventListener('timeupdate', function () {
        if (!audio.duration) return;

        fill.style.width = (audio.currentTime / audio.duration * 100) + '%';
        time.textContent = fmt(audio.currentTime) + ' / ' + fmt(audio.duration);
    });

    bar.addEventListener('click', function (e) {
        if (!audio.duration) return;

        var rect = bar.getBoundingClientRect();
        var rate = (e.clientX - rect.left) / rect.width;

        audio.currentTime = Math.min(Math.max(rate, 0), 1) * audio.duration;
    });

    load(index, false);
})();
</script>
KRATOSMUSIC;

    return $html;
}


?>
