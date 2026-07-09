<!DOCTYPE html>
<?php
    $isRtl = app()->getLocale() === 'ar';
?>

<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" dir="<?php echo e($isRtl ? 'rtl' : 'ltr'); ?>">
<head>
    <meta charset="UTF-8">
    <title><?php echo e($title ?? __('site.page_title')); ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/png" href="<?php echo e(asset('images/brand/favicon.png')); ?>">
    <link rel="apple-touch-icon" href="<?php echo e(asset('images/brand/apple-touch-icon.png')); ?>">

    <meta name="description" content="<?php echo e(__('site.footer_brand_desc')); ?>">
    <meta property="og:title" content="<?php echo e($title ?? __('site.page_title')); ?>">
    <meta property="og:description" content="<?php echo e(__('site.footer_brand_desc')); ?>">
    <meta property="og:image" content="<?php echo e(asset('images/brand/og-image.jpg')); ?>">
    <meta property="og:url" content="<?php echo e(url()->current()); ?>">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo e($title ?? __('site.page_title')); ?>">
    <meta name="twitter:description" content="<?php echo e(__('site.footer_brand_desc')); ?>">
    <meta name="twitter:image" content="<?php echo e(asset('images/brand/og-image.jpg')); ?>">

    <link rel="stylesheet" href="<?php echo e(asset('css/randot-public.css')); ?>">
</head>
<body class="<?php echo e($isRtl ? 'rtl' : 'ltr'); ?>">

<header class="public-header">
    <div class="public-container nav-wrapper">
        <a href="<?php echo e(route('home')); ?>#home" class="brand">
            <img src="<?php echo e(asset('images/brand/logo-light.png')); ?>" alt="Randot Travel Logo" class="brand-logo-img">
        </a>

        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-button">Menu</label>

        <nav class="public-nav">
            <a href="<?php echo e(route('home')); ?>#home"><?php echo e(__('site.home')); ?></a>
            <a href="<?php echo e(route('home')); ?>#services"><?php echo e(__('site.services')); ?></a>
            <a href="<?php echo e(route('home')); ?>#packages"><?php echo e(__('site.packages')); ?></a>
            <a href="<?php echo e(route('home')); ?>#expertise"><?php echo e(__('site.expertise')); ?></a>
            <a href="<?php echo e(route('home')); ?>#reviews"><?php echo e(__('site.reviews')); ?></a>
            <a href="<?php echo e(route('home')); ?>#tailor-made"><?php echo e(__('site.tailor_made')); ?></a>
            <a href="<?php echo e(route('home')); ?>#vip"><?php echo e(__('site.vip')); ?></a>
            <a href="<?php echo e(route('home')); ?>#about"><?php echo e(__('site.about')); ?></a>
            <a href="<?php echo e(route('home')); ?>#contact"><?php echo e(__('site.contact')); ?></a>

            <div class="nav-actions">
                <div class="language-tabs language-switcher">
                    <a href="<?php echo e(route('language.switch', 'en')); ?>" class="<?php echo e(app()->getLocale() === 'en' ? 'active' : ''); ?>">EN</a>
                    <a href="<?php echo e(route('language.switch', 'fr')); ?>" class="<?php echo e(app()->getLocale() === 'fr' ? 'active' : ''); ?>">FR</a>
                    <a href="<?php echo e(route('language.switch', 'vi')); ?>" class="<?php echo e(app()->getLocale() === 'vi' ? 'active' : ''); ?>">VI</a>
                    <a href="<?php echo e(route('language.switch', 'ar')); ?>" class="<?php echo e(app()->getLocale() === 'ar' ? 'active' : ''); ?>">AR</a>
                </div>

                <?php if(auth()->guard()->check()): ?>
                    <details class="account-dropdown">
                        <summary class="account-trigger">
                            <span class="account-icon"><?php echo e(strtoupper(substr(auth()->user()->name ?? 'A', 0, 1))); ?></span>
                            <span class="account-label"><?php echo e(__('site.my_account')); ?></span>
                        </summary>

                        <div class="account-menu">
                            <div class="account-user">
                                <strong><?php echo e(auth()->user()->name); ?></strong>
                                <span><?php echo e(auth()->user()->email); ?></span>
                            </div>

                            <?php if(auth()->user()->isAdmin()): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>"><?php echo e(__('site.admin_dashboard')); ?></a>
                                <a href="<?php echo e(route('admin.services.index')); ?>"><?php echo e(__('site.manage_services')); ?></a>
                                <a href="<?php echo e(route('admin.packages.index')); ?>"><?php echo e(__('site.manage_packages')); ?></a>
                            <?php else: ?>
                                <a href="<?php echo e(route('client.dashboard')); ?>"><?php echo e(__('site.client_dashboard')); ?></a>
                            <?php endif; ?>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit"><?php echo e(__('site.logout')); ?></button>
                            </form>
                        </div>
                    </details>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="nav-cta"><?php echo e(__('site.login')); ?></a>
                <?php endif; ?>
            </div>
        </nav>
    </div>
</header>

<?php if(session('success')): ?>
    <div class="public-success"><?php echo e(session('success')); ?></div>
<?php endif; ?>

<?php if(session('error')): ?>
    <div class="public-errors"><div class="public-container"><?php echo e(session('error')); ?></div></div>
<?php endif; ?>

<?php if($errors->any()): ?>
    <div class="public-errors">
        <div class="public-container">
            <strong><?php echo e(__('site.please_fix_errors')); ?></strong>
            <ul>
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li><?php echo e($error); ?></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
        </div>
    </div>
<?php endif; ?>

<?php echo $__env->yieldContent('content'); ?>

<a href="#home" class="back-to-top" aria-label="Back to top">↑</a>

<footer class="public-footer">
    <div class="public-container footer-grid">
        <div>
            <h3>Randot Travel</h3>
            <p><?php echo e(__('site.footer_brand_desc')); ?></p>

<div class="social-links social-icon-links">
    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
        <img src="<?php echo e(asset('images/social/facebook.svg')); ?>" alt="">
        <span>Facebook</span>
    </a>

    <a href="#" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
        <img src="<?php echo e(asset('images/social/instagram.svg')); ?>" alt="">
        <span>Instagram</span>
    </a>

    <a href="#contact" aria-label="Contact Form">
        <img src="<?php echo e(asset('images/social/contact.svg')); ?>" alt="">
        <span>Contact</span>
    </a>

    <a href="mailto:info@randottravel.co.uk" aria-label="Email">
        <img src="<?php echo e(asset('images/social/email.svg')); ?>" alt="">
        <span>Email</span>
    </a>
</div>
        </div>

        <div>
            <h4><?php echo e(__('site.support')); ?></h4>
            <p>
                <?php echo e(__('site.footer_address')); ?>:<br>
                Randot Travel Ltd<br>
                Britannia House<br>
                1–11 Glenthorne Road<br>
                London W6 0LH<br>
                United Kingdom
            </p>
            <p><?php echo e(__('site.footer_email')); ?>:<br><a href="mailto:info@randottravel.co.uk">info@randottravel.co.uk</a></p>
            <p><?php echo e(__('site.footer_phone')); ?>:<br><a href="tel:+442030049707">+44 (0)20 3004 9707</a></p>
        </div>

        <div>
            <h4><?php echo e(__('site.quick_links')); ?></h4>
            <p>
                <a href="<?php echo e(route('home')); ?>#packages"><?php echo e(__('site.footer_packages')); ?></a><br>
                <a href="<?php echo e(route('home')); ?>#tailor-made"><?php echo e(__('site.footer_tailor_made')); ?></a><br>
                <a href="<?php echo e(route('home')); ?>#vip"><?php echo e(__('site.footer_vip')); ?></a><br>
                <a href="<?php echo e(route('home')); ?>#reviews"><?php echo e(__('site.footer_reviews')); ?></a><br>
                <a href="<?php echo e(route('home')); ?>#contact"><?php echo e(__('site.footer_contact')); ?></a>
            </p>
        </div>
    </div>

    <div class="public-container footer-bottom">
        <span>© <?php echo e(date('Y')); ?> Randot Travel. <?php echo e(__('site.copyright')); ?></span>
        <span><?php echo e(__('site.footer_tagline')); ?></span>
    </div>
</footer>

</body>
</html>
<?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/layouts/public.blade.php ENDPATH**/ ?>