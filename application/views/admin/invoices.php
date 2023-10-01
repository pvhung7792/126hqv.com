<div class="wrapper">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
          </div>
          <div class="col-sm-6">
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <a href="<?php echo base_url('admin/create_invoice') ?>" class="btn btn-success">Tạo hóa đơn</a>
                <a href="<?php echo base_url('admin/create_invoice_all') ?>" class="btn btn-primary">Tạo tất cả hóa đơn của tháng</a>
              </div>
              <div class="card-body">
                <table id="example1" class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>Thời gian</th>
                      <th>Phòng</th>
                      <th>Tổng tiền</th>
                      <th>Trạng thái thanh toán</th>
                      <th class="no-sort">Hành động</th>
                    </tr>
                  </thead>
                  <tbody>
                  <?php foreach($invoices as $key => $invoice): ?>
                        <tr>
                            <td><?php echo 'Tháng '.$invoice['month'].'/'.$invoice['year']; ?></td>
                            <td><a href="<?php echo base_url('admin/invoice_form/update/' . $invoice['id']); ?>"><?php echo $invoice['room_name']; ?></a></td>
                            <td><?php echo format_price($invoice['total']); ?></td>
                            <td>
                              <div class="dropdown">
                                  <?php if($invoice['status'] == 0): ?>
                                    <span class="badge bg-danger dropdown-toggle" data-toggle="dropdown">Chưa thanh toán</span>
                                  <?php elseif($invoice['status'] == 1): ?>
                                    <span class="badge bg-warning dropdown-toggle" data-toggle="dropdown">Đang chờ xác nhận</span>
                                  <?php elseif($invoice['status'] == 2): ?>
                                    <span class="badge bg-success dropdown-toggle" data-toggle="dropdown">Đã thanh toán</span>
                                  <?php endif; ?>
                                  <div class="dropdown-menu">
                                    <?php if($invoice['status'] != 0): ?>
                                      <a class="dropdown-item" href="<?php echo base_url('admin/invoice_status_update/' .$invoice['id'].'/0') ?>"><span class="badge bg-danger">Chưa thanh toán</span></a>
                                    <?php endif; ?>
                                    
                                    <?php if($invoice['status'] != 1): ?>
                                      <a class="dropdown-item" href="<?php echo base_url('admin/invoice_status_update/' .$invoice['id'].'/1') ?>"><span class="badge bg-warning">Đang chờ xác nhận</span</a>
                                    <?php endif; ?>
                                    
                                    <?php if($invoice['status'] != 2): ?>
                                      <a class="dropdown-item" href="<?php echo base_url('admin/invoice_status_update/' .$invoice['id'].'/2') ?>"><span class="badge bg-success">Đã thanh toán</span></a>
                                    <?php endif; ?>
                                  </div>
                              </div>
                            </td>
                            <td>
                                <div class="btn-group">
                                    <button type="button" class="btn btn-info dropdown-toggle dropdown-icon" data-toggle="dropdown">
                                    <span class="sr-only">Toggle Dropdown</span>
                                    </button>
                                    <div class="dropdown-menu" role="menu">
                                      <a class="dropdown-item" href="#" onclick="return confirm_modal('<?php echo base_url('admin/invoice_delete/'. $invoice['id']); ?>')">Xóa</a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>