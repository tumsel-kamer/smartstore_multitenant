{{--
    This partial displays the main financial statistic cards for the dashboard.
    It expects:
    - $financialStats: An array with 'monthly_revenue', 'annual_revenue', 'monthly_profit'.
    - $quickStats: An array with 'total_customers'.
--}}
<div class="row">
    <!-- Revenue Card (Monthly) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Revenu (Mensuel)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{-- Assumes a 'format_currency' helper exists --}}
                            {{ format_currency($financialStats['monthly_revenue'] ?? 0) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-euro-sign fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Revenue Card (Annual) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Revenu (Annuel)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ format_currency($financialStats['annual_revenue'] ?? 0) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Profit Card (Monthly) -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                            Bénéfice (Mensuel)
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ format_currency($financialStats['monthly_profit'] ?? 0) }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Total Customers Card -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Clients Totaux
                        </div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">
                            {{ $quickStats['total_customers'] ?? 0 }}
                        </div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>