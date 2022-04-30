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
          <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url('admin/contract')  ?>">Admin</a></li>
              <li class="breadcrumb-item active">tạo hoá đơn</li>
            </ol>
          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <!-- left column -->
          <div class="col-md-6 offset-md-3">
            <!-- general form elements -->
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Tạo mới</h3>
              </div>
              <!-- /.card-header -->
              <!-- form start -->
              <form action="<?php echo base_url('admin/invoice_form/add/' . $invoice_data['contract_id']) ?>" method="post">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="month">Tháng</label>
                                <input type="number" class="form-control" name="month" id="month" value="<?php echo $invoice_data['month']; ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="year">Năm</label>
                                <input type="number" class="form-control" name="year" id="year" value="<?php echo $invoice_data['year']; ?>" readonly>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="room_id">Số phòng</label>
                                <p><b><?php echo $this->admin_model->get_room_by_id($invoice_data['room_id'])->row('name') ?></b></p>
                                <input type="number" class="form-control" name="room_id" id="room_id" value="<?php echo $invoice_data['room_id']; ?>" hidden>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="room">Tiền phòng</label>
                                <p><b><?php echo format_price($invoice_data['room']) ?></b></p>
                                <input type="number" class="form-control" name="room" id="room" value="<?php echo $invoice_data['room']; ?>" hidden>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Số điện tháng trước</label>
                                <p><b><?php echo $invoice_data['last_month_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Số điện tháng này</label>
                                <p><b><?php echo $invoice_data['this_month_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Lượng điện sử dụng</label>
                                <p><b><?php echo $invoice_data['this_month_elec'] - $invoice_data['last_month_elec'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Thành tiền</label>
                                <p><b><?php echo format_price($invoice_data['electrical']) ?></b></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Số nước tháng trước</label>
                                <p><b><?php echo $invoice_data['last_month_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Số nước tháng này</label>
                                <p><b><?php echo $invoice_data['this_month_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Lượng nước sử dụng</label>
                                <p><b><?php echo $invoice_data['this_month_water'] - $invoice_data['last_month_water'] ?></b></p>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="room_id">Thành tiền</label>
                                <p><b><?php echo format_price($invoice_data['water']) ?></b></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /.card-body -->

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Xác nhận</button>
                </div>
              </form>
            </div>

          </div>
        </div>
        <!-- /.row -->
      </div><!-- /.container-fluid -->
    </section>
    <!-- /.content -->
  </div>