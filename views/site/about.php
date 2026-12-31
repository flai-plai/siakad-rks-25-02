<?php

declare(strict_types=1);

/** @var yii\web\View $this */

use yii\helpers\Html;

$this->title = 'About';
$this->params['breadcrumbs'][] = $this->title;
$this->params['meta_description'] = 'Learn more about this Yii2-powered application.';
$this->params['meta_keywords'] = 'yii, yii2, about, php, framework';
?>
<div class="site-about d-flex align-items-center justify-content-center py-4">
    <div class="card border-0 shadow-lg overflow-hidden w-100" style="max-width: 920px; border-radius: 16px;">
        <div class="row g-0">
            <!-- Panel Kiri (Gradasi sama seperti Login & Contact) -->
            <div class="col-md-5 d-flex flex-column justify-content-between p-4 p-md-5 text-white"
                 style="background: linear-gradient(160deg, #3298c9 0%, #43b692 55%, #84d046 100%); min-height: 420px;">
                <div>
                    <h4 class="fw-bold mb-0">
                        <span class="me-1">🌱</span>yiiframework
                    </h4>
                </div>
                <div class="mt-5">
                    <h2 class="fw-bold mb-3">About<br>Us</h2>
                    <p class="small mb-0 opacity-75">
                        Mengenal lebih dekat sistem informasi akademik yang dibangun dengan Yii 2 Framework.
                    </p>
                </div>
            </div>

            <!-- Panel Kanan (Dark Theme) -->
            <div class="col-md-7 p-4 p-md-5 text-light d-flex flex-column justify-content-center"
                 style="background-color: #212529;">
                <div class="text-center mb-4">
                    <h2 class="fw-bold mb-1">About Application</h2>
                    <p class="text-secondary small mb-0">
                        Sistem Informasi Akademik (SIAKAD) RKS-25-02
                    </p>
                </div>

                <p class="text-light-50 small mb-4">
                    Aplikasi ini dikembangkan menggunakan <strong>Yii 2 Framework</strong> dengan
                    dukungan <strong>PHP 8.3</strong> dan database <strong>MySQL</strong> untuk
                    mengelola data akademik seperti mata kuliah, dosen, dan program studi.
                </p>

                <div class="row g-3 mb-4 small">
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100" style="background-color: #2b3035;">
                            <div class="fw-semibold text-info mb-1">Framework</div>
                            <div class="text-secondary">Yii 2 Basic Template</div>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="p-3 rounded-3 h-100" style="background-color: #2b3035;">
                            <div class="fw-semibold text-info mb-1">Fitur Utama</div>
                            <div class="text-secondary">Auth & CRUD Akademik</div>
                        </div>
                    </div>
                </div>

                <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                    <?= Html::a(
                        'Go to Homepage',
                        Yii::$app->homeUrl,
                        ['class' => 'btn btn-info text-white fw-semibold px-4']
                    ) ?>
                    <?= Html::a(
                        'Contact Us',
                        ['/site/contact'],
                        ['class' => 'btn btn-outline-light px-4']
                    ) ?>
                </div>
            </div>
        </div>
    </div>
</div>