<?php $__env->startSection('content'); ?>

<section id="home" class="hero">
    <div class="public-container hero-inner">
        <div class="hero-grid">
            <div class="hero-copy fade-up">
                <p class="eyebrow"><?php echo e(__('site.hero_eyebrow')); ?></p>

                <h1><?php echo e(__('site.hero_title')); ?></h1>

                <p class="lead"><?php echo e(__('site.hero_lead')); ?></p>

                <div class="hero-actions">
                    <a href="#packages" class="btn btn-gold"><?php echo e(__('site.hero_view_tours')); ?></a>
                    <a href="#contact" class="btn btn-outline"><?php echo e(__('site.hero_plan_tour')); ?></a>
                </div>
            </div>

            <div class="signature-card fade-up">
                <p class="eyebrow"><?php echo e(__('site.signature_eyebrow')); ?></p>

                <h3><?php echo e(__('site.signature_title')); ?></h3>

                <ul>
                    <li><?php echo e(__('site.signature_route_1')); ?></li>
                    <li><?php echo e(__('site.signature_route_2')); ?></li>
                    <li><?php echo e(__('site.signature_route_3')); ?></li>
                    <li><?php echo e(__('site.signature_route_4')); ?></li>
                    <li><?php echo e(__('site.signature_route_5')); ?></li>
                </ul>

                <div class="stats-row">
                    <div class="stat-box">
                        <strong>16–40</strong>
                        <span><?php echo e(__('site.stat_group_size')); ?></span>
                    </div>

                    <div class="stat-box">
                        <strong>3–6</strong>
                        <span><?php echo e(__('site.stat_country_routes')); ?></span>
                    </div>

                    <div class="stat-box">
                        <strong>UK</strong>
                        <span><?php echo e(__('site.stat_inbound_operator')); ?></span>
                    </div>
                </div>
            </div>
        </div>

        <div class="catalogue-strip" aria-label="<?php echo e(__('site.catalogue_aria')); ?>">
            <div class="catalogue-track">
                <?php $__currentLoopData = $featuredPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#packages" class="catalogue-item">
                        <strong><?php echo e($package->translated('title')); ?></strong>
                        <span><?php echo e($package->duration_days); ?> <?php echo e(__('site.days')); ?> · <?php echo e($package->translated('destination')); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                <?php $__currentLoopData = $featuredPackages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="#packages" class="catalogue-item">
                        <strong><?php echo e($package->translated('title')); ?></strong>
                        <span><?php echo e($package->duration_days); ?> <?php echo e(__('site.days')); ?> · <?php echo e($package->translated('destination')); ?></span>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="ad-spots">
            <article class="ad-card ad-float" style="--ad-image: url('<?php echo e(asset('images/ads/Hotel coordination.png')); ?>');">
                <div class="ad-content">
                    <span><?php echo e(__('site.ad_premium_label')); ?></span>
                    <h3><?php echo e(__('site.ad_premium_title')); ?></h3>
                    <p><?php echo e(__('site.ad_premium_text')); ?></p>
                </div>
            </article>

            <article class="ad-card ad-float" style="--ad-image: url('<?php echo e(asset('images/ads/Coach and transfer support.png')); ?>');">
                <div class="ad-content">
                    <span><?php echo e(__('site.ad_transport_label')); ?></span>
                    <h3><?php echo e(__('site.ad_transport_title')); ?></h3>
                    <p><?php echo e(__('site.ad_transport_text')); ?></p>
                </div>
            </article>

            <article class="ad-card ad-float" style="--ad-image: url('<?php echo e(asset('images/ads/Business group planning.png')); ?>');">
                <div class="ad-content">
                    <span><?php echo e(__('site.ad_corporate_label')); ?></span>
                    <h3><?php echo e(__('site.ad_corporate_title')); ?></h3>
                    <p><?php echo e(__('site.ad_corporate_text')); ?></p>
                </div>
            </article>
        </div>
    </div>
</section>

<section id="services" class="section section-alt">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow"><?php echo e(__('site.services_eyebrow')); ?></p>
            <h2><?php echo e(__('site.services_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.services_lead')); ?></p>
        </div>

        <div class="grid grid-2">
            <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <article class="service-premium-card">
                    <?php if($service->translated('marketing_badge')): ?>
                        <span class="service-badge"><?php echo e($service->translated('marketing_badge')); ?></span>
                    <?php endif; ?>

                    <p class="eyebrow"><?php echo e($service->translated('subtitle')); ?></p>
                    <h3><?php echo e($service->translated('name')); ?></h3>

                    <p><?php echo e($service->translated('description')); ?></p>

                    <?php if($service->translated('detailed_description')): ?>
                        <p><?php echo e($service->translated('detailed_description')); ?></p>
                    <?php endif; ?>

                    <?php if($service->packages->count() > 0): ?>
                        <ul>
                            <?php $__currentLoopData = $service->packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($package->translated('title')); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>

                        <a href="#packages" class="service-link"><?php echo e(__('site.service_explore_related')); ?></a>
                    <?php elseif(($service->slug ?? '') === 'tailor-made-corporate-tour'): ?>
                        <a href="#tailor-made" class="service-link"><?php echo e(__('site.service_build_company_tour')); ?></a>
                    <?php else: ?>
                        <a href="#vip" class="service-link"><?php echo e(__('site.service_request_vip')); ?></a>
                    <?php endif; ?>
                </article>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</section>

<section class="section section-light" id="why-randot">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow"><?php echo e(__('site.why_randot_eyebrow')); ?></p>
            <h2><?php echo e(__('site.why_randot_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.why_randot_lead')); ?></p>
        </div>

        <div class="why-grid">
            <?php for($i = 1; $i <= 4; $i++): ?>
                <article class="why-card">
                    <span><?php echo e(str_pad($i, 2, '0', STR_PAD_LEFT)); ?></span>
                    <h3><?php echo e(__('site.why_' . $i . '_title')); ?></h3>
                    <p><?php echo e(__('site.why_' . $i . '_text')); ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section id="packages" class="section">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow"><?php echo e(__('site.packages_eyebrow')); ?></p>
            <h2><?php echo e(__('site.packages_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.packages_lead')); ?></p>
        </div>

        <?php if($packages->count() > 0): ?>
            <div class="grid grid-3">
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php echo $__env->make('partials.package-card', ['package' => $package], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php else: ?>
            <p><?php echo e(__('site.no_packages')); ?></p>
        <?php endif; ?>
    </div>
</section>

<section id="package-request" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow"><?php echo e(__('site.package_request_eyebrow')); ?></p>
            <h2><?php echo e(__('site.package_request_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.package_request_lead')); ?></p>
        </div>

        <form action="<?php echo e(route('tour-request.store')); ?>" method="POST" class="form-card">
            <?php echo csrf_field(); ?>
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="normal_package">

            <h3><?php echo e(__('site.package_request_form_title')); ?></h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="<?php echo e(__('site.form_full_name')); ?>" value="<?php echo e(old('name')); ?>" required>
                <input type="email" name="email" placeholder="<?php echo e(__('site.form_email')); ?>" value="<?php echo e(old('email')); ?>" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value=""><?php echo e(__('site.form_code')); ?></option>
                    <?php $__currentLoopData = __('site.phone_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php if(old('phone_country_code') === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="phone_number" placeholder="<?php echo e(__('site.form_phone_number')); ?>" value="<?php echo e(old('phone_number')); ?>">
            </div>

            <input type="text" name="company_name" placeholder="<?php echo e(__('site.form_company_name')); ?>" value="<?php echo e(old('company_name')); ?>">
              
            <label for="tour_package_id">
    <?php echo e(__('site.request_selected_package')); ?>

</label>

            <select name="tour_package_id" id="tour_package_id">
                <option value=""><?php echo e(__('site.select_package')); ?></option>
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($package->id); ?>" <?php if(old('tour_package_id') == $package->id): echo 'selected'; endif; ?>>
                        <?php echo e($package->translated('title')); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <div class="form-row">
                <input type="number" name="travelers_count" placeholder="<?php echo e(__('site.form_travelers_count')); ?>" value="<?php echo e(old('travelers_count')); ?>">
                <input type="date" name="preferred_date" value="<?php echo e(old('preferred_date')); ?>" aria-label="<?php echo e(__('site.form_preferred_date')); ?>">
            </div>

            <textarea name="message" placeholder="<?php echo e(__('site.form_additional_notes')); ?>"><?php echo e(old('message')); ?></textarea>
            <button type="submit" class="btn btn-gold"><?php echo e(__('site.request_submit')); ?></button>
        </form>
    </div>
</section>

<section id="expertise" class="section section-light">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow"><?php echo e(__('site.expertise_eyebrow')); ?></p>
            <h2><?php echo e(__('site.expertise_title')); ?></h2>
            <p class="section-text"><?php echo e(__('site.expertise_lead')); ?></p>
        </div>

        <div class="grid grid-3">
            <?php for($i = 1; $i <= 3; $i++): ?>
                <article class="expertise-card">
                    <span class="expertise-number"><?php echo e(str_pad($i, 2, '0', STR_PAD_LEFT)); ?></span>
                    <h3><?php echo e(__('site.expertise_' . $i . '_title')); ?></h3>
                    <p><?php echo e(__('site.expertise_' . $i . '_text')); ?></p>
                </article>
            <?php endfor; ?>
        </div>
    </div>
</section>

<section id="tailor-made" class="section section-alt">
    <div class="public-container split">
        <div>
            <p class="eyebrow"><?php echo e(__('site.tailor_eyebrow')); ?></p>
            <h2><?php echo e(__('site.tailor_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.tailor_lead')); ?></p>
            <p><?php echo e(__('site.tailor_text')); ?></p>
        </div>

        <form action="<?php echo e(route('tour-request.store')); ?>" method="POST" class="form-card">
            <?php echo csrf_field(); ?>
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="tailor_made">

            <h3><?php echo e(__('site.tailor_form_title')); ?></h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="<?php echo e(__('site.form_contact_person')); ?>" value="<?php echo e(old('name')); ?>" required>
                <input type="email" name="email" placeholder="<?php echo e(__('site.form_email')); ?>" value="<?php echo e(old('email')); ?>" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value=""><?php echo e(__('site.form_code')); ?></option>
                    <?php $__currentLoopData = __('site.phone_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php if(old('phone_country_code') === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="phone_number" placeholder="<?php echo e(__('site.form_phone_number')); ?>" value="<?php echo e(old('phone_number')); ?>">
            </div>

            <input type="text" name="company_name" placeholder="<?php echo e(__('site.form_company_name')); ?>" value="<?php echo e(old('company_name')); ?>">

            <select name="tour_package_id">
                <option value=""><?php echo e(__('site.base_package_if_any')); ?></option>
                <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($package->id); ?>" <?php if(old('tour_package_id') == $package->id): echo 'selected'; endif; ?>>
                        <?php echo e($package->translated('title')); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <div class="form-row">
                <input type="text" name="destination" placeholder="<?php echo e(__('site.form_destination')); ?>" value="<?php echo e(old('destination')); ?>">
                <input type="number" name="travelers_count" placeholder="<?php echo e(__('site.form_travelers_count')); ?>" value="<?php echo e(old('travelers_count')); ?>">
            </div>

            <div class="form-row">
                <input type="date" name="preferred_date" value="<?php echo e(old('preferred_date')); ?>" aria-label="<?php echo e(__('site.form_preferred_date')); ?>">
                <select name="currency">
                    <option value="$" <?php if(old('currency') === '$'): echo 'selected'; endif; ?>>USD $</option>
                    <option value="€" <?php if(old('currency') === '€'): echo 'selected'; endif; ?>>EUR €</option>
                    <option value="£" <?php if(old('currency') === '£'): echo 'selected'; endif; ?>>GBP £</option>
                    <option value="MAD " <?php if(old('currency') === 'MAD '): echo 'selected'; endif; ?>>MAD</option>
                    <option value="VND " <?php if(old('currency') === 'VND '): echo 'selected'; endif; ?>>VND ₫</option>
                    <option value="AED " <?php if(old('currency') === 'AED '): echo 'selected'; endif; ?>>AED</option>
                    <option value="SAR " <?php if(old('currency') === 'SAR '): echo 'selected'; endif; ?>>SAR</option>
                </select>
            </div>

            <div class="form-row">
                <input type="number" name="budget_min" placeholder="<?php echo e(__('site.form_budget_min')); ?>" value="<?php echo e(old('budget_min')); ?>" min="0">
                <input type="number" name="budget_max" placeholder="<?php echo e(__('site.form_budget_max')); ?>" value="<?php echo e(old('budget_max')); ?>" min="0">
            </div>

            <textarea name="message" placeholder="<?php echo e(__('site.tailor_message_placeholder')); ?>"><?php echo e(old('message')); ?></textarea>
            <button type="submit" class="btn btn-gold"><?php echo e(__('site.send_tailor_request')); ?></button>
        </form>
    </div>
</section>

<section id="vip" class="section">
    <div class="public-container split">
        <div>
            <p class="eyebrow"><?php echo e(__('site.vip_eyebrow')); ?></p>
            <h2><?php echo e(__('site.vip_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.vip_lead')); ?></p>
            <p><?php echo e(__('site.vip_text')); ?></p>
        </div>

        <form action="<?php echo e(route('tour-request.store')); ?>" method="POST" class="form-card">
            <?php echo csrf_field(); ?>
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <input type="hidden" name="type" value="vip">

            <h3><?php echo e(__('site.vip_form_title')); ?></h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="<?php echo e(__('site.form_full_name')); ?>" value="<?php echo e(old('name')); ?>" required>
                <input type="email" name="email" placeholder="<?php echo e(__('site.form_email')); ?>" value="<?php echo e(old('email')); ?>" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value=""><?php echo e(__('site.form_code')); ?></option>
                    <?php $__currentLoopData = __('site.phone_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php if(old('phone_country_code') === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="phone_number" placeholder="<?php echo e(__('site.form_phone_number')); ?>" value="<?php echo e(old('phone_number')); ?>">
            </div>

            <div class="form-row">
                <input type="number" name="travelers_count" placeholder="<?php echo e(__('site.form_travelers_count')); ?>" value="<?php echo e(old('travelers_count')); ?>">
                <input type="text" name="destination" placeholder="<?php echo e(__('site.form_destination')); ?>" value="<?php echo e(old('destination')); ?>">
            </div>

            <div class="form-row">
                <input type="date" name="preferred_date" value="<?php echo e(old('preferred_date')); ?>" aria-label="<?php echo e(__('site.form_preferred_date')); ?>">
                <select name="currency">
                    <option value="$" <?php if(old('currency') === '$'): echo 'selected'; endif; ?>>USD $</option>
                    <option value="€" <?php if(old('currency') === '€'): echo 'selected'; endif; ?>>EUR €</option>
                    <option value="£" <?php if(old('currency') === '£'): echo 'selected'; endif; ?>>GBP £</option>
                    <option value="MAD " <?php if(old('currency') === 'MAD '): echo 'selected'; endif; ?>>MAD</option>
                    <option value="VND " <?php if(old('currency') === 'VND '): echo 'selected'; endif; ?>>VND ₫</option>
                    <option value="AED " <?php if(old('currency') === 'AED '): echo 'selected'; endif; ?>>AED</option>
                    <option value="SAR " <?php if(old('currency') === 'SAR '): echo 'selected'; endif; ?>>SAR</option>
                </select>
            </div>

            <div class="form-row">
                <input type="number" name="budget_min" placeholder="<?php echo e(__('site.form_budget_min')); ?>" value="<?php echo e(old('budget_min')); ?>" min="0">
                <input type="number" name="budget_max" placeholder="<?php echo e(__('site.form_budget_max')); ?>" value="<?php echo e(old('budget_max')); ?>" min="0">
            </div>

            <textarea name="vip_desires" placeholder="<?php echo e(__('site.vip_desires_placeholder')); ?>"><?php echo e(old('vip_desires')); ?></textarea>
            <textarea name="message" placeholder="<?php echo e(__('site.form_additional_notes')); ?>"><?php echo e(old('message')); ?></textarea>
            <button type="submit" class="btn btn-gold"><?php echo e(__('site.send_vip_request')); ?></button>
        </form>
    </div>
</section>

<section id="reviews" class="section section-light">
    <div class="public-container">
        <div class="section-head">
            <p class="eyebrow"><?php echo e(__('site.reviews_eyebrow')); ?></p>
            <h2><?php echo e(__('site.reviews_title')); ?></h2>
            <p class="lead"><?php echo e(__('site.reviews_lead')); ?></p>
        </div>

        <?php if($reviews->count() > 0): ?>
            <div class="reviews-carousel-wrap">
                <div class="reviews-controls">
                    <button type="button" class="review-nav" onclick="scrollReviews(-1)">
                        ← <?php echo e(__('site.previous')); ?>

                    </button>

                    <button type="button" class="review-nav" onclick="scrollReviews(1)">
                        <?php echo e(__('site.next')); ?> →
                    </button>
                </div>

                <div class="reviews-carousel" id="reviewsCarousel">
                    <?php $__currentLoopData = $reviews; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $review): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $reviewPhoto = $review->client_photo ? ltrim($review->client_photo, '/') : null;
                            $packagePhoto = $review->package?->image ? ltrim($review->package->image, '/') : null;

                            $displayPhoto = $reviewPhoto ?: $packagePhoto;
                            $isPackagePhoto = ! $reviewPhoto && $packagePhoto;
                        ?>

                        <article class="review-slide-card">
                            <?php if($displayPhoto): ?>
                                <div class="review-photo <?php echo e($isPackagePhoto ? 'review-photo-package' : ''); ?>">
                                    <img src="<?php echo e(asset($displayPhoto)); ?>"
                                         alt="<?php echo e($reviewPhoto ? __('site.review_client_photo') : __('site.review_package_image')); ?>"
                                         loading="lazy">
                                </div>
                            <?php else: ?>
                                <div class="review-no-photo">
                                    <span><?php echo e(strtoupper(substr($review->user?->name ?? 'R', 0, 1))); ?></span>
                                </div>
                            <?php endif; ?>

                            <p class="review-date">
                                <?php echo e(__('site.review_written')); ?> <?php echo e($review->created_at->format('M d, Y')); ?>

                            </p>

                            <h3><?php echo e($review->title ?? __('site.review_fallback_title')); ?></h3>

                            <div class="review-stars">
                                <?php for($i = 1; $i <= 5; $i++): ?>
                                    <?php if($i <= ($review->rating ?? 5)): ?>
                                        ★
                                    <?php else: ?>
                                        ☆
                                    <?php endif; ?>
                                <?php endfor; ?>
                            </div>

                            <p class="review-text">
                                “<?php echo e(\Illuminate\Support\Str::limit($review->comment, 120)); ?>”
                            </p>

                            <div class="review-author">
                                <strong><?php echo e($review->user?->name ?? __('site.review_client_fallback')); ?></strong>

                                <?php if($review->package): ?>
                                    <span><?php echo e($review->package->translated('title')); ?></span>
                                <?php else: ?>
                                    <span><?php echo e(__('site.review_package_fallback')); ?></span>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        <?php else: ?>
            <div class="review-empty">
                <h3><?php echo e(__('site.no_reviews_title')); ?></h3>
                <p><?php echo e(__('site.no_reviews_text')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<script>
    function scrollReviews(direction) {
        const carousel = document.getElementById('reviewsCarousel');
        if (!carousel) return;
        const cardWidth = carousel.querySelector('.review-slide-card')?.offsetWidth || 320;
        carousel.scrollBy({ left: direction * (cardWidth + 28), behavior: 'smooth' });
    }

    function selectPackageForRequest(event, packageId) {
        if (event) event.preventDefault();
        const packageSelect = document.getElementById('tour_package_id') || document.querySelector('[name="tour_package_id"]');
        if (packageSelect) {
            packageSelect.value = packageId;
            packageSelect.dispatchEvent(new Event('change'));
        }
        const requestSection = document.getElementById('package-request');
        if (requestSection) requestSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }
</script>

<section id="about" class="section section-light about-randot">
    <div class="public-container split">
        <div>
            <p class="eyebrow"><?php echo e(__('site.about_eyebrow')); ?></p>

            <h2><?php echo e(__('site.about_title')); ?></h2>

            <p class="lead">
                <?php echo e(__('site.about_lead')); ?>

            </p>

            <p>
                <?php echo e(__('site.about_text')); ?>

            </p>
        </div>

        <div class="about-panel">
            <h3><?php echo e(__('site.about_panel_title')); ?></h3>

            <ul>
                <li><?php echo e(__('site.about_point_1')); ?></li>
                <li><?php echo e(__('site.about_point_2')); ?></li>
                <li><?php echo e(__('site.about_point_3')); ?></li>
                <li><?php echo e(__('site.about_point_4')); ?></li>
                <li><?php echo e(__('site.about_point_5')); ?></li>
            </ul>
        </div>
    </div>
</section>

<section id="contact" class="section section-alt">
    <div class="public-container split">
        <div>
           <p class="eyebrow"><?php echo e(__('site.request_eyebrow')); ?></p>

<h2><?php echo e(__('site.request_title')); ?></h2>

<p class="lead">
    <?php echo e(__('site.request_lead')); ?>

</p>


        </div>

        <form action="<?php echo e(route('contact.store')); ?>" method="POST" class="form-card">
            <?php echo csrf_field(); ?>
            <div class="honeypot-field" aria-hidden="true">
                <label>Website</label>
                <input type="text" name="website_url" value="" tabindex="-1" autocomplete="off">
            </div>
            <h3><?php echo e(__('site.contact_form_title')); ?></h3>

            <div class="form-row">
                <input type="text" name="name" placeholder="<?php echo e(__('site.form_your_name')); ?>" value="<?php echo e(old('name')); ?>" required>
                <input type="email" name="email" placeholder="<?php echo e(__('site.form_your_email')); ?>" value="<?php echo e(old('email')); ?>" required>
            </div>

            <div class="form-row">
                <select name="phone_country_code">
                    <option value=""><?php echo e(__('site.form_code')); ?></option>
                    <?php $__currentLoopData = __('site.phone_countries'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $code => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($code); ?>" <?php if(old('phone_country_code') === $code): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <input type="text" name="phone_number" placeholder="<?php echo e(__('site.form_phone_number')); ?>" value="<?php echo e(old('phone_number')); ?>">
            </div>

            <input type="text" name="company_name" placeholder="<?php echo e(__('site.form_company_name')); ?>" value="<?php echo e(old('company_name')); ?>">

            <select name="service">
                <option value=""><?php echo e(__('site.select_service')); ?></option>
                <?php $__currentLoopData = $services; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $service): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($service->name); ?>" <?php if(old('service') === $service->name): echo 'selected'; endif; ?>>
                        <?php echo e($service->translated('name')); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>

            <textarea name="message" placeholder="<?php echo e(__('site.write_message')); ?>" required><?php echo e(old('message')); ?></textarea>
            <button type="submit" class="btn btn-gold"><?php echo e(__('site.send_message')); ?></button>
        </form>
    </div>
</section>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.public', ['title' => __('site.page_title')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Next Level Pc\Desktop\l\project\team-chalie\resources\views/home.blade.php ENDPATH**/ ?>