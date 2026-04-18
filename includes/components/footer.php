<?php require_once __DIR__ . '/../../config.php'; ?>
<link rel="stylesheet" href="<?= asset_url('css/styles.css') ?>"/>

<div class="footer">
            <div class="footer-logo">
                <img src="<?= asset_url('img/logo_black.png') ?>" alt="">
            </div>
            <div class="footer-content">
                <div class="footer-links">
                    <div class="footer-column">
                        <a href="<?= base_path('about-us.php') ?>">About HomePlate</a>
                        <a href="<?= base_path('register/?role=customer') ?>">Become a customer</a>
                    </div>
                    <div class="footer-column">
                        <a href="<?= base_path('register/?role=chef') ?>">Become a cook</a>
                        <a href="<?= base_path('register/?role=driver') ?>">Sign up to deliver</a>
                    </div>
                </div>
                <div class="footer-copyright">
                    <p>© 2025 HomePlate. All rights reserved</p>
                </div>
            </div>
        </div>