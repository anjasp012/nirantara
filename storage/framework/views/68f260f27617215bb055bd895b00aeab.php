<?php

use Livewire\Attributes\Layout;
use App\Models\Campaign;
use App\Models\CampaignCategory;
use Livewire\Component;

new #[Layout('layouts.app')] class extends Component {
    public function render()
    {
        $categories = CampaignCategory::all();
        $urgentCampaigns = Campaign::where('is_emergency', true)->where('status', 'active')->limit(4)->get();
        $allCampaigns = Campaign::where('status', 'active')->orderBy('created_at', 'desc')->paginate(12);

        return view('pages.public.home', [
            'categories' => $categories,
            'urgentCampaigns' => $urgentCampaigns,
            'allCampaigns' => $allCampaigns,
        ]);
    }
};
?>

<div>
    
    <nav class="navbar-kitabisa shadow-sm">
        <div class="container d-flex align-items-center">
            <a href="/" class="navbar-brand">
                <img src="<?php echo e(asset('assets/images/logo.png')); ?>" alt="logo">
            </a>

            <div class="search-container d-none d-md-block">
                <i class="bi bi-search"></i>
                <input type="text" placeholder="Cari bantuan atau penggalangan dana...">
            </div>

            <div class="ms-auto d-flex align-items-center gap-3">
                <a href="<?php echo e(route('fundraiser.daftar')); ?>"
                    class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold d-none d-md-block">Galang Dana</a>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->guard()->check()): ?>
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="text-dark"><i class="bi bi-person-circle fs-4"></i></a>
                <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>"
                        class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">Masuk</a>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        </div>
    </nav>

    
    <div class="container py-4">
        
        <div id="heroCarousel" class="carousel slide hero-slider mb-4" data-bs-ride="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="https://source.unsplash.com/random/1200x500/?charity,muslim" class="d-block w-100"
                        alt="...">
                </div>
                <div class="carousel-item">
                    <img src="https://source.unsplash.com/random/1200x500/?orphanage,donation" class="d-block w-100"
                        alt="...">
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <span class="carousel-control-prev-icon"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <span class="carousel-control-next-icon"></span>
            </button>
        </div>

        
        <div class="row g-3 mb-5 overflow-auto flex-nowrap pb-2 scrollbar-hidden">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                <div class="col-3 col-md-1" style="min-width: 80px;">
                    <a href="#" class="category-item text-center d-block">
                        <div class="icon-wrapper">
                            <i class="bi bi-heart"></i>
                        </div>
                        <span class="text-truncate d-block"><?php echo e($cat->name); ?></span>
                    </a>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            
            <div class="col-3 col-md-1" style="min-width: 80px;">
                <a href="#" class="category-item text-center d-block text-danger">
                    <div class="icon-wrapper bg-danger text-white">
                        <i class="bi bi-lightning-fill"></i>
                    </div>
                    <span class="text-danger">Urgensi</span>
                </a>
            </div>
        </div>

        
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($urgentCampaigns->count() > 0): ?>
            <section class="mb-5">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Hampir Mencapai Target <i class="bi bi-fire text-danger"></i></h5>
                    <a href="#" class="text-primary fw-bold small text-decoration-none">Lihat Semua</a>
                </div>
                <div class="row g-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $urgentCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                        <div class="col-6 col-md-3">
                            <div class="card campaign-card h-100">
                                <a href="<?php echo e(route('campaign.detail', $c->slug)); ?>" wire:navigate
                                    class="text-decoration-none text-dark">
                                    <img src="<?php echo e($c->thumbnail_url); ?>" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <div class="campaign-title"><?php echo e($c->title); ?></div>
                                        <div class="fundraiser-info">
                                            <span
                                                class="foundation-name"><?php echo e($c->fundraiser->foundation_name ?? 'Inisiatif Kebaikan'); ?></span>
                                            <i class="bi bi-patch-check-fill verified-badge shadow-sm"
                                                title="Verified"></i>
                                        </div>
                                        <div class="progress">
                                            <?php $percent = min(100, ($c->collected_amount / max(1, $c->target_amount)) * 100); ?>
                                            <div class="progress-bar" style="width: <?php echo e($percent); ?>%"></div>
                                        </div>
                                        <div class="campaign-stats">
                                            <div class="collected">
                                                <span class="label">Terkumpul</span>
                                                <span class="amount text-primary">Rp
                                                    <?php echo e(number_format($c->collected_amount, 0, ',', '.')); ?></span>
                                            </div>
                                            <div class="days-left">
                                                <span class="label">Sisa Hari</span>
                                                <span
                                                    class="count"><?php echo e($c->end_date ? now()->diffInDays($c->end_date) : '-'); ?></span>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        
        <section class="mb-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-bold mb-0">Program Inisiatif Kebaikan</h5>
            </div>
            <div class="row g-3">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $allCampaigns; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoop($loop->index); ?><?php endif; ?>
                    <div class="col-6 col-md-3">
                        <div class="card campaign-card h-100">
                            <a href="<?php echo e(route('campaign.detail', $c->slug)); ?>" wire:navigate
                                class="text-decoration-none text-dark">
                                <img src="<?php echo e($c->thumbnail_url); ?>" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="campaign-title"><?php echo e($c->title); ?></div>
                                    <div class="fundraiser-info">
                                        <span
                                            class="foundation-name"><?php echo e($c->fundraiser->foundation_name ?? 'Inisiatif Kebaikan'); ?></span>
                                        <i class="bi bi-patch-check-fill verified-badge shadow-sm"
                                            title="Verified"></i>
                                    </div>
                                    <div class="progress">
                                        <?php $percent = min(100, ($c->collected_amount / max(1, $c->target_amount)) * 100); ?>
                                        <div class="progress-bar" style="width: <?php echo e($percent); ?>%"></div>
                                    </div>
                                    <div class="campaign-stats">
                                        <div class="collected">
                                            <span class="label">Terkumpul</span>
                                            <span class="amount text-primary">Rp
                                                <?php echo e(number_format($c->collected_amount, 0, ',', '.')); ?></span>
                                        </div>
                                        <div class="days-left">
                                            <span class="label">Sisa Hari</span>
                                            <span
                                                class="count"><?php echo e($c->end_date ? now()->diffInDays($c->end_date) : '-'); ?></span>
                                        </div>
                                    </div>
                                </div>
                            </a>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <div class="mt-4">
                <?php echo e($allCampaigns->links()); ?>

            </div>
        </section>
    </div>

    
    <div class="d-md-none fixed-bottom bg-white border-top py-2 px-4 shadow-lg">
        <div class="d-flex justify-content-between align-items-center">
            <a href="/" class="text-primary text-center d-block">
                <i class="bi bi-house-door-fill fs-5 mb-1 d-block"></i>
                <span style="font-size: 10px; font-weight: 700;">Home</span>
            </a>
            <a href="#" class="text-muted text-center d-block">
                <i class="bi bi-grid fs-5 mb-1 d-block"></i>
                <span style="font-size: 10px; font-weight: 700;">Katalog</span>
            </a>
            <a href="#" class="text-muted text-center d-block">
                <i class="bi bi-heart fs-5 mb-1 d-block"></i>
                <span style="font-size: 10px; font-weight: 700;">Donasi Saya</span>
            </a>
            <a href="#" class="text-muted text-center d-block">
                <i class="bi bi-person fs-5 mb-1 d-block"></i>
                <span style="font-size: 10px; font-weight: 700;">Akun</span>
            </a>
        </div>
    </div>
</div>

<style>
    .scrollbar-hidden::-webkit-scrollbar {
        display: none;
    }

    .scrollbar-hidden {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }
</style>
<?php /**PATH C:\laragon\www\majesticbalitrip\resources\views/pages/public/home.blade.php ENDPATH**/ ?>