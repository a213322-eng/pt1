<?php
ob_start();
?>

<div class="card shadow border-0 border-start border-5 border-primary mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col">
                <h2 class="mb-1">Invoice</h2>
                <p class="text-muted mb-0">Order #0001</p>
            </div>
            <div class="col-auto">
                <button type="button" class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer me-1"></i>Print</button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body p-4">
        <div class="row mb-4">
            <div class="col-6">
                <h4 class="mb-0">VectorNest</h4>
                <p class="text-muted mb-0">Sales Invoice</p>
            </div>
            <div class="col-6 text-end">
                <strong>Invoice No.: </strong>0001<br>
                <strong>Date: </strong>2026-10-03
            </div>
        </div>
        <br>
        <div class="row mb-4">
            <div class="col-6">
                <strong>Customer</strong><br>
                Alice Johnson<br>
                012-3456789
            </div>
            <div class="col-6 text-end">
                <strong>Staff</strong><br>
                Jane Smith<br>
                janesmith@example.com
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Product</th>
                        <th>Unit Price</th>
                        <th>Quantity</th>
                        <th class="text-end">Amount</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Social Media Icon Pack</td>
                        <td>RM25.00</td>
                        <td>2</td>
                        <td class="text-end">RM50.00</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Nature Flat Icons</td>
                        <td>RM18.50</td>
                        <td>1</td>
                        <td class="text-end">RM18.50</td>
                    </tr>
                    <tr><td colspan="5" class="text-center">No more products added to this order</td></tr>
                </tbody>
                <tfoot>
                    <tr><th colspan="4" class="text-end">Grand Total</th><th class="text-end">RM68.50</th></tr>
                </tfoot>
            </table>
        </div>
        <a href="orderdetails.php" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i>Back</a>
    </div>
</div>

<style>
@media print {
    #mySidebar,
    #myBurger,
    .btn {
        display: none !important;
    }
    .card {
        box-shadow: none !important;
        border: 0 !important;
    }
    body, .bg-light {
        background: #fff !important;
    }
}
</style>

<?php
$content = ob_get_clean();
require_once 'layout.php';
?>
