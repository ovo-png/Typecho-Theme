<?php if (!defined('__TYPECHO_ROOT_DIR__')) exit; ?>
<div id="sidebar">
<?php //作者简介 ?>
<?php if (!empty($this->options->sidebarBlock) && in_array('ShowAuthor', $this->options->sidebarBlock)): ?>
			<aside id="kratos_about-5" class="widget amadeus_about clearfix">
			<div class="photo-background"><div class="photo-background" style="background:url(<?php $this->options->themeUrl('images/about.jpg'); ?>) no-repeat center center; -webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover; background-size: cover;"></div></div>
			<div class="photo-wrapper clearfix"><div class="photo-wrapper-tip text-center"> <img class="about-photo" src="<?php echo htmlspecialchars(kratosOwnerAvatar(), ENT_QUOTES, 'UTF-8'); ?>"></div></div>
			<div class="textwidget"><p align="center"><?php if ($this->options->authordesc): ?><?php $this->options->authordesc(); ?><?php else: ?><?php endif; ?></p></div>
			</aside>
<?php endif; ?>

<?php //搜索框 ?>
<?php if (!empty($this->options->sidebarBlock) && in_array('ShowSearch', $this->options->sidebarBlock)): ?>
	<aside id="kratos_search" class="widget widget_kratos_search clearfix"><h4 class="widget-title">搜索</h4><form role="search" method="get" action="<?php $this->options ->siteUrl(); ?>"><div class="form-group"> <input type="text" name="s" id="s" placeholder="输入关键字，回车搜索" class="form-control" x-webkit-speech=""></div></form></aside>
<?php endif; ?>

<?php //热门随机文章 ?>
<?php if (!empty($this->options->sidebarBlock) && in_array('ShowRecent', $this->options->sidebarBlock)): ?>
    <aside class="widget widget_kratos_poststab">
	<ul id="tabul" class="nav nav-tabs nav-justified visible-lg">
	<li><a href="#rand" data-toggle="tab">随机文章</a></li></ul>
	<ul id="tabul" class="nav nav-tabs nav-justified visible-md">
	<li><a href="#rand" data-toggle="tab">随机</a></li>
	</ul>
	<div class="tab-content"><div class="tab-pane fade" id="newest">
	    <ul class="list-group"><?php $this->widget('Widget_Contents_Post_Recent','pageSize=6')->to($post); ?><?php while($post->next()): ?>
	<a class="list-group-item visible-lg" title="<?php $post->title(); ?>" href="<?php $post->permalink(); ?>" rel="bookmark">
	    <i class="fa  fa-book"></i> <?php $post->title(); ?></a><?php endwhile; ?>
	</ul></div>
	<div class="tab-pane fade" id="rand"><ul class="list-group"> 
	<?php theme_random_posts(); ?>
	</ul></div>
	</div>
	</aside>
<?php endif; ?>

<?php //分类目录 ?>
<?php if (!empty($this->options->sidebarBlock) && in_array('ShowCategory', $this->options->sidebarBlock)): ?>
	<aside id="categories-6" class="widget widget_categories clearfix">
	<h4 class="widget-title">分类目录</h4><ul><?php $this->widget('Widget_Metas_Category_List')->to($cats);?><?php while ($cats->next()): ?>
	<li class="cat-item"><a href="<?php $cats->permalink()?>"><?php $cats->name()?></a> (<?php $cats->count()?>)</li><?php endwhile; ?>
	</ul></aside>
<?php endif; ?>


<?php //音乐播放器（独立卡片，开关在主题设置里） ?>
<?php echo kratosMusicPlayer(); ?>

<?php //赞助码 ?>
<?php if ($this->options->sponsorQr && 'off' !== $this->options->sponsorEnable): ?>
	<?php
	$sponsorTitle = trim((string) $this->options->sponsorTitle);

	/* 没填，或还是老默认的“赞助”，一律显示新文案 */
	if ('' === $sponsorTitle || '赞助' === $sponsorTitle) {
		$sponsorTitle = '请我喝咖啡';
	}
	?>
	<aside id="kratos_sponsor" class="widget widget_kratos_sponsor clearfix">
	<h4 class="widget-title"><?php echo htmlspecialchars($sponsorTitle, ENT_QUOTES, 'UTF-8'); ?></h4>
	<div class="kratos-sponsor-body">
		<img class="kratos-sponsor-qr" src="<?php echo htmlspecialchars($this->options->sponsorQr, ENT_QUOTES, 'UTF-8'); ?>" alt="<?php echo htmlspecialchars($sponsorTitle, ENT_QUOTES, 'UTF-8'); ?>" loading="lazy">
		<?php if ($this->options->sponsorTip): ?><p class="kratos-sponsor-tip"><?php echo htmlspecialchars($this->options->sponsorTip, ENT_QUOTES, 'UTF-8'); ?></p><?php endif; ?>
	</div>
	</aside>
<?php endif; ?>

<?php //广告位 ?>
<?php if ($this->options->ad_sidebar): ?>
	<aside id="kratos_ad-2" class="widget widget_kratos_ad clearfix">
	<?php $this->options->ad_sidebar(); ?>
    </aside>
<?php endif; ?>


	
</div>
