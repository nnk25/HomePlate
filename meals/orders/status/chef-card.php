<?php
// Expects: $chefData (array), $orderNumber (string) in scope
require_once __DIR__.'/../../../includes/url_helpers.php';
if (empty($chefData)) return;
$chefImg =$chefData['profile_image'] ? base_path('uploads/chef/profile_images/'.$chefData['profile_image']) : asset_url('img/icons/user.png');
?>
<div class="chef-card">
    <div class="summary-header">
        <h3>Chef Details</h3>
    </div>
    <div class="row">

        <div class="chef-avatar">
            <img src="<?php echo htmlspecialchars($chefImg); ?>" alt="Chef Image" height="64" width="64">
        </div>
        <div class="chef-body">
            <div class="chef-name">
                <?php echo htmlspecialchars($chefData['first_name'] . ' ' . $chefData['last_name']); ?>
            </div>
            <?php if (!empty($chefData['kitchen_name'])): ?>
            <div class="chef-kitchen"><?php echo htmlspecialchars($chefData['kitchen_name']); ?></div>
            <?php endif; ?>
            <?php if (!empty($chefData['kitchen_address'])): ?>
            <div class="chef-address"><?php echo htmlspecialchars($chefData['kitchen_address']); ?></div>
            <?php endif; ?>
            <div class="chef-rating">
            <i class="fa-solid fa-star" style="color: rgb(255, 212, 59);"></i>
            <span><?php echo htmlspecialchars($chefData['rating_average'] ?? '0'); ?></span>
        </div>
        </div>
        <div class="chef-actions">
            <?php if (!empty($chefData['phone'])): ?>
            <a class="btn btn-outline" href="tel:<?php echo htmlspecialchars($chefData['phone']); ?>">Call</a>
            <?php endif; ?>
            <a class="btn btn-outline"
                href="../../../messages?orderNumber=<?php echo urlencode($orderNumber); ?>&role=cook&userId=<?php echo htmlspecialchars($chefData['user_id'] ?? ''); ?>">Message</a>
        </div>
        
    </div>
</div>