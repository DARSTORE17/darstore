<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$pageTitle = 'Content Settings';
$currentAdminPage = 'content';
$errors = [];

$fields = [
    'site_logo' => 'Site logo',
    'hero_eyebrow' => 'Hero eyebrow',
    'hero_title' => 'Hero title',
    'hero_description' => 'Hero description',
    'hero_image' => 'Hero image URL',
    'hero_video' => 'Hero video URL',
    'about_title' => 'About title',
    'about_description' => 'About description',
    'contact_office' => 'Office location',
    'contact_phone' => 'Phone number',
    'contact_email' => 'Email address',
    'whatsapp_number' => 'WhatsApp number',
    'whatsapp_message' => 'WhatsApp message',
    'facebook_url' => 'Facebook URL',
    'instagram_url' => 'Instagram URL',
    'linkedin_url' => 'LinkedIn URL',
    'tiktok_url' => 'TikTok URL',
    'map_query' => 'Main map query',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $payload = [];
    foreach ($fields as $key => $label) {
        $payload[$key] = normalize_text($_POST[$key] ?? '');
    }

    $currentLogo = site_setting('site_logo');
    $currentHeroImage = site_setting('hero_image', default_hero_image());
    $currentHeroVideo = site_setting('hero_video');

    if ($payload['hero_title'] === '' || $payload['about_title'] === '' || $payload['contact_email'] === '') {
        $errors[] = 'Please complete the main hero, about, and contact fields.';
    }

    $logoUpload = $_FILES['site_logo_file'] ?? null;
    if (($logoUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_media($logoUpload, $errors);
        if ($upload !== null) {
            if ($upload['media_type'] !== 'image') {
                $errors[] = 'Logo must be a JPG or PNG image.';
                remove_uploaded_file($upload['file_name']);
            } else {
                $payload['site_logo'] = $upload['file_name'];
                if ($currentLogo !== '' && $currentLogo !== $payload['site_logo']) {
                    remove_uploaded_file($currentLogo);
                }
            }
        }
    } elseif ($payload['site_logo'] === '') {
        $payload['site_logo'] = $currentLogo;
    }

    $heroImageUpload = $_FILES['hero_image_file'] ?? null;
    if (($heroImageUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_media($heroImageUpload, $errors);
        if ($upload !== null) {
            if ($upload['media_type'] !== 'image') {
                $errors[] = 'Hero image must be a JPG or PNG image.';
                remove_uploaded_file($upload['file_name']);
            } else {
                $payload['hero_image'] = $upload['file_name'];
                if ($currentHeroImage !== '' && $currentHeroImage !== $payload['hero_image']) {
                    remove_uploaded_file($currentHeroImage);
                }
            }
        }
    } elseif ($payload['hero_image'] === '') {
        $payload['hero_image'] = $currentHeroImage;
    }

    $heroVideoUpload = $_FILES['hero_video_file'] ?? null;
    if (($heroVideoUpload['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
        $upload = upload_media($heroVideoUpload, $errors);
        if ($upload !== null) {
            if ($upload['media_type'] !== 'video') {
                $errors[] = 'Hero background video must be an MP4 video.';
                remove_uploaded_file($upload['file_name']);
            } else {
                $payload['hero_video'] = $upload['file_name'];
                if ($currentHeroVideo !== '' && $currentHeroVideo !== $payload['hero_video']) {
                    remove_uploaded_file($currentHeroVideo);
                }
            }
        }
    } elseif ($payload['hero_video'] === '') {
        $payload['hero_video'] = $currentHeroVideo;
    }

    if (!$errors) {
        save_site_settings($payload);
        set_flash('success', 'Content settings updated successfully.');
        redirect(BASE_URL . 'admin/content.php');
    }
}

require_once __DIR__ . '/../includes/admin_header.php';
?>
<div class="form-card">
    <h2>Homepage and contact content</h2>
    <p class="muted">Update the core website copy, logo, hero media, WhatsApp CTA, and the main map search area.</p>
    <?php if ($errors): ?>
        <div class="alert error"><?= e(implode(' ', $errors)); ?></div>
    <?php endif; ?>
    <form method="post" enctype="multipart/form-data">
        <input type="hidden" name="csrf_token" value="<?= e(csrf_token()); ?>">
        <input type="hidden" name="site_logo" value="<?= e(site_setting('site_logo')); ?>">
        <div class="form-grid">
            <label>
                Site logo upload
                <input type="file" name="site_logo_file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
            </label>
            <label>
                Current logo
                <?php $siteLogoUrl = site_logo_url(); ?>
                <?php if ($siteLogoUrl !== ''): ?>
                    <img src="<?= e($siteLogoUrl); ?>" alt="Current site logo" class="media-preview" style="max-width:120px;aspect-ratio:1/1;object-fit:cover;border-radius:18px;">
                <?php else: ?>
                    <span class="muted">Using default letter logo.</span>
                <?php endif; ?>
            </label>
            <label>
                Hero eyebrow
                <input type="text" name="hero_eyebrow" value="<?= e(site_setting('hero_eyebrow')); ?>">
            </label>
            <label>
                Hero title
                <input type="text" name="hero_title" required value="<?= e(site_setting('hero_title')); ?>">
            </label>
            <label>
                Hero image URL
                <input type="url" name="hero_image" value="<?= e(site_setting('hero_image', default_hero_image())); ?>" placeholder="https://example.com/hero.jpg">
            </label>
            <label>
                Hero image upload
                <input type="file" name="hero_image_file" accept=".jpg,.jpeg,.png,image/jpeg,image/png">
            </label>
            <label>
                Hero video URL
                <input type="url" name="hero_video" value="<?= e(site_setting('hero_video')); ?>" placeholder="https://example.com/hero.webm or .mp4">
            </label>
            <label>
                Hero background video upload
                <input type="file" name="hero_video_file" accept=".mp4,video/mp4">
            </label>
            <label>
                Current hero media
                <?php $heroVideoUrl = site_setting('hero_video') !== '' ? media_url(site_setting('hero_video')) : ''; ?>
                <?php if ($heroVideoUrl !== ''): ?>
                    <video class="media-preview" style="max-width:220px;border-radius:18px;" muted controls>
                        <source src="<?= e($heroVideoUrl); ?>" type="<?= e(media_mime_type(site_setting('hero_video'))); ?>">
                    </video>
                <?php else: ?>
                    <img src="<?= e(image_url(site_setting('hero_image', default_hero_image()), default_hero_image())); ?>" alt="Current hero image" class="media-preview" style="max-width:220px;border-radius:18px;">
                <?php endif; ?>
            </label>
            <label>
                Office location
                <input type="text" name="contact_office" value="<?= e(site_setting('contact_office')); ?>">
            </label>
            <label>
                Phone number
                <input type="text" name="contact_phone" value="<?= e(site_setting('contact_phone')); ?>">
            </label>
            <label>
                Email address
                <input type="email" name="contact_email" required value="<?= e(site_setting('contact_email')); ?>">
            </label>
            <label>
                Main map query
                <input type="text" name="map_query" value="<?= e(site_setting('map_query')); ?>" placeholder="Zanzibar or Tanzania">
            </label>
            <label>
                WhatsApp number
                <input type="text" name="whatsapp_number" value="<?= e(site_setting('whatsapp_number')); ?>" placeholder="255712345678">
            </label>
            <label>
                WhatsApp message
                <input type="text" name="whatsapp_message" value="<?= e(site_setting('whatsapp_message')); ?>">
            </label>
            <label>
                Facebook URL
                <input type="url" name="facebook_url" value="<?= e(site_setting('facebook_url')); ?>" placeholder="https://facebook.com/yourpage">
            </label>
            <label>
                Instagram URL
                <input type="url" name="instagram_url" value="<?= e(site_setting('instagram_url')); ?>" placeholder="https://instagram.com/yourprofile">
            </label>
            <label>
                LinkedIn URL
                <input type="url" name="linkedin_url" value="<?= e(site_setting('linkedin_url')); ?>" placeholder="https://linkedin.com/company/yourpage">
            </label>
            <label>
                TikTok URL
                <input type="url" name="tiktok_url" value="<?= e(site_setting('tiktok_url')); ?>" placeholder="https://tiktok.com/@yourprofile">
            </label>
        </div>
        <label>
            Hero description
            <textarea name="hero_description" required><?= e(site_setting('hero_description')); ?></textarea>
        </label>
        <label>
            About title
            <input type="text" name="about_title" required value="<?= e(site_setting('about_title')); ?>">
        </label>
        <label>
            About description
            <textarea name="about_description" required><?= e(site_setting('about_description')); ?></textarea>
        </label>
        <button type="submit">Save Content Settings</button>
    </form>
</div>
<?php require_once __DIR__ . '/../includes/admin_footer.php'; ?>
