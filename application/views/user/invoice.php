<div class="content-wrapper">
<div class="content-header">
    <div class="container-fluid">
    <div class="row mb-2">
        <div class="col-sm-6">
        <h1 class="m-0">Hóa đơn</h1>
        </div>
        <div class="col-sm-6">

        </div>
    </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            <?php if($this_month_invoice): ?>
            <div class="col-md-12">
                <h4>Hóa đơn tháng này</h4>
            </div>
            <?php 
            foreach($invoices as $key => $invoice){
                if($this_month_invoice['id'] == $invoice['id']){
                    unset($invoices[$key]);
                }
            } 
            ?>
            <div class="col-md-3">
                <a href="<?php echo base_url('user/invoice_detail/'.$this_month_invoice['id']) ?>">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">Tháng <?php echo $this_month_invoice['month'] ?>/<?php echo $this_month_invoice['year'] ?></h3>
                    </div>
                    <div class="card-body">
                        <strong><i class="fas fa-money-bill mr-1"></i> Số tiền</strong>
                        <p class="text-muted">
                        <?php echo format_price($this_month_invoice['total']); ?>
                        </p>
                        <?php if($this_month_invoice['status'] == 0): ?>
                        <span class="badge bg-danger">Chưa thanh toán</span>
                        <?php elseif($this_month_invoice['status'] == 1): ?>
                        <span class="badge bg-warning">Đang chờ xác nhận</span>
                        <?php elseif($this_month_invoice['status'] == 2): ?>
                        <span class="badge bg-success">Đã thanh toán</span>
                        <?php endif; ?>
                    </div>
                </div>
                </a>
            </div>
            <?php endif; ?>
        </div>
        <div class="row">
            <div class="col-md-12">
                <h4>Hóa đơn tháng trước</h4>
            </div>
            <?php foreach($invoices as $invoice): ?>
            <div class="col-md-3 col-sm-6">
                <a href="<?php echo base_url('user/invoice_detail/'.$invoice['id']) ?>">
                <div class="card card-success">
                    <div class="card-header">
                        <h3 class="card-title">Tháng <?php echo $invoice['month'] ?>/<?php echo $invoice['year'] ?></h3>
                    </div>
                    <div class="card-body">
                        <strong><i class="fas fa-money-bill mr-1"></i> Số tiền</strong>
                        <p class="text-muted">
                        <?php echo format_price($invoice['total']); ?>
                        </p>
                        <?php if($invoice['status'] == 0): ?>
                        <span class="badge bg-danger">Chưa thanh toán</span>
                        <?php elseif($invoice['status'] == 1): ?>
                        <span class="badge bg-warning">Đang chờ xác nhận</span>
                        <?php elseif($invoice['status'] == 2): ?>
                        <span class="badge bg-success">Đã thanh toán</span>
                        <?php endif; ?>
                    </div>
                </div>
                </a>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
</div>