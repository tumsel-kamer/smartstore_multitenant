<php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\exports\SalesExport;
use App\Exports\UsersExport;
use App\Exports\CustomersExport;
Use App\Exports\ProductsExport;
use App\Exports\ExoensesExport;
use App\Exports\OrdersExport;
use App\Exports\QuotesExport;
use App\Exports\ReceivablesExport;
use App\Models\Sale;
use App\Models\Customer;
use app\Models\Product;
use App\Models\Expense;
use app\Models\Order;
use app\Models\Quote;
use App\Models\Receivable;
use Maatwebsite\Excel\Facades\Excel;
use Symphony\Component\HttpFoundation\BinaryFileResponse;
use Illuminate\Support\Facades\Log;
use ZipArchive;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;   

class ExportController extends Controller
{

  /**
   * Map of export types to their corresponding export classes and filenames.
   *
   * @var array
   */

  protected const EXPORT_TYPES = [
        'sales' => ['class' => SalesExport::class, 'sales.xlsx'],
        'customers' => [CustomersExport::class, 'customers.xlsx'],
        'products' => [ProductsExport::class, 'products.xlsx'],
        'expenses' => [ExpensesExport::class, 'expenses.xlsx'],
        'orders' => [OrdersExport::class, 'orders.xlsx'],
        'quotes' => [QuotesExport::class, 'quotes.xlsx'],
        'receivables' => [ReceivablesExport::class, 'receivables.xlsx'],
        'users' => [UsersExport::class, 'users.xlsx'],
    ];
    public function exportUsers()
    {
        return Excel::download(new UsersExport, 'users.xlsx');
    }
}
