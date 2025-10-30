<?php if (isset($component)) { $__componentOriginal4619374cef299e94fd7263111d0abc69 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4619374cef299e94fd7263111d0abc69 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.app-layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
     <?php $__env->slot('header', null, []); ?> 
        <div class="d-flex justify-content-between align-items-center">
            <h2 class="h4 mb-0">
                <a href="<?php echo e(route('receivables.index')); ?>" class="text-decoration-none text-muted me-2">
                    <i class="fas fa-arrow-left"></i>
                </a>
                Rapports - Créances
            </h2>
        </div>
     <?php $__env->endSlot(); ?>

    <div class="py-5" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); min-height: calc(100vh - 200px);">
        <div class="container-fluid">
            <!-- Header Section -->
            <div class="mb-5">
                <h3 class="fw-bold mb-2">Tableau de Bord des Rapports</h3>
                <p class="text-muted">Analysez vos créances avec nos rapports détaillés</p>
            </div>

            <div class="row g-4">
                <!-- Rapport par Client - Bleu -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.by-customer')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-blue">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Par Client</h5>
                                <p class="card-text text-muted small">
                                    Visualisez les créances par client avec les détails de paiement
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #0d6efd;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Rapport Mensuel - Cyan -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.monthly')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-cyan">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3" style="color: #0dcaf0;">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Rapport Mensuel</h5>
                                <p class="card-text text-muted small">
                                    Analyse détaillée des créances par mois et par année
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #0dcaf0;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Rapport par Échéance - Jaune/Orange -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.by-due-date')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-warning">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3" style="color: #ff9800;">
                                    <i class="fas fa-hourglass-half"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Par Échéance</h5>
                                <p class="card-text text-muted small">
                                    Regroupement par date d'échéance avec alertes de retard
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #ff9800;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Rapport par Statut - Vert -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.by-status')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-success">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3" style="color: #28a745;">
                                    <i class="fas fa-chart-pie"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Par Statut</h5>
                                <p class="card-text text-muted small">
                                    Distribution et analyse des statuts de paiement en graphiques
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #28a745;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Rapport d'Âge - Rouge -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.aging')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-danger">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3" style="color: #dc3545;">
                                    <i class="fas fa-fire"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Âge des Créances</h5>
                                <p class="card-text text-muted small">
                                    Aging report avec classification des retards par période
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #dc3545;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>

                <!-- Rapport de Paiements - Violet -->
                <div class="col-md-6 col-lg-4">
                    <a href="<?php echo e(route('receivables.reports.payments')); ?>" class="text-decoration-none">
                        <div class="card border-0 shadow report-card card-purple">
                            <div class="card-border-top"></div>
                            <div class="card-body text-center p-4">
                                <div class="report-icon mb-3" style="color: #6f42c1;">
                                    <i class="fas fa-money-bill-wave"></i>
                                </div>
                                <h5 class="card-title fw-bold mb-2">Paiements</h5>
                                <p class="card-text text-muted small">
                                    Historique complet et analyse des paiements reçus
                                </p>
                                <div class="mt-3 pt-3 border-top">
                                    <small class="fw-bold" style="color: #6f42c1;">
                                        <i class="fas fa-arrow-right"></i> Voir le rapport
                                    </small>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php $__env->startPush('styles'); ?>
    <style>
        .report-card {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border-radius: 12px;
            overflow: hidden;
            background: #ffffff;
            position: relative;
        }

        .card-border-top {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            transition: height 0.3s ease;
        }

        .card-blue .card-border-top {
            background: linear-gradient(90deg, #0d6efd 0%, #0dcaf0 100%);
        }

        .card-cyan .card-border-top {
            background: linear-gradient(90deg, #0dcaf0 0%, #00bcd4 100%);
        }

        .card-warning .card-border-top {
            background: linear-gradient(90deg, #ff9800 0%, #ffc107 100%);
        }

        .card-success .card-border-top {
            background: linear-gradient(90deg, #28a745 0%, #20c997 100%);
        }

        .card-danger .card-border-top {
            background: linear-gradient(90deg, #dc3545 0%, #fd7e14 100%);
        }

        .card-purple .card-border-top {
            background: linear-gradient(90deg, #6f42c1 0%, #e83e8c 100%);
        }

        .report-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15) !important;
        }

        .report-card:hover .card-border-top {
            height: 6px;
        }

        .report-icon {
            font-size: 2.5rem;
            transition: all 0.3s ease;
        }

        .report-card:hover .report-icon {
            transform: scale(1.15) rotate(-5deg);
        }

        .report-card .card-title {
            color: #1a1a1a;
            font-size: 1.1rem;
            transition: color 0.3s ease;
        }

        .report-card:hover .card-title {
            color: #0d6efd;
        }

        .report-card .card-text {
            font-size: 0.9rem;
            line-height: 1.5;
        }

        @media (max-width: 768px) {
            .report-card:hover {
                transform: translateY(-4px);
            }

            .report-icon {
                font-size: 2rem;
            }
        }
    </style>
    <?php $__env->stopPush(); ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $attributes = $__attributesOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__attributesOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4619374cef299e94fd7263111d0abc69)): ?>
<?php $component = $__componentOriginal4619374cef299e94fd7263111d0abc69; ?>
<?php unset($__componentOriginal4619374cef299e94fd7263111d0abc69); ?>
<?php endif; ?><?php /**PATH C:\xampp\htdocs\smartstore\resources\views/receivables/reports/index.blade.php ENDPATH**/ ?>